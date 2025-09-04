<?php

namespace App\Http\Controllers;

use App\Models\PushNotificationModel;
use App\Models\AdminLoginModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;


class OtheController extends Controller
{
    public function SelectNotification()
    {
        $roleID = Session::get('RoleID');  
        $loginID = Session::get('loginID');  

        // ✅ Get all related admin IDs
        if ($roleID == 5) {
            $adminIDs = AdminLoginModel::where('ParentUserID', $loginID)
                ->pluck('loginID')
                ->toArray();
        } else {
            $adminIDs = $this->getFullTeamIDNew($loginID);
        }

        // ✅ Base query
        $query = PushNotificationModel::whereDate('PostedDate', Carbon::today())
            ->orderBy('PushNotificationID', 'desc')
            ->with(['notificationaddby', 'notificationsednto']);

        // ✅ Role-based filtering
        if ($roleID == "1") {
            // Super Admin → no extra filter
        } elseif (in_array($roleID, ["2", "3", "4"])) {
            $query->whereIn('loginIDto', $adminIDs);
        } else {
            $query->where('loginIDto', $loginID);
        }

        // ✅ Fetch notifications
        $NotificationModel = $query->get();

        // ✅ Count unread notifications (SQL level, not in-memory)
        $NotificationModelCountWithZero = (clone $query)->where('IsRead', 0)->count();

        return [
            'NotificationModel' => $NotificationModel,
            'NotificationModelCountWithZero' => $NotificationModelCountWithZero
        ];
    }

    private function getFullTeamIDNew($parentID)
    {
        $teamIDs = [$parentID];
        $children = AdminLoginModel::where('ParentUserID', $parentID)->pluck('loginID');

        foreach ($children as $childID) {
            $teamIDs = array_merge($teamIDs, $this->getFullTeamIDNew($childID));
        }

        return $teamIDs;
    }

    public function SelectAllNotification()
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $query = PushNotificationModel::query();
        $loginID = Session::get('loginID');
        $roleID = Session::get('RoleID');
        if ($roleID == "1") {
            // Super Admin: See all users except root (loginID = 1)
            $User = AdminLoginModel::where("loginID", ">", 1)
                ->orderBy('FullName', 'asc')
                ->get();

            $NotificationModel = $query
                ->orderBy('PushNotificationID', 'desc')
                ->with(['notificationaddby', 'notificationsednto'])
                ->get();
        } else {
            // Team Lead: See team members added under this user
            $adminIDs = AdminLoginModel::where('ParentUserID', $loginID)
                ->pluck('loginID')
                ->toArray();

            $User = AdminLoginModel::whereIn("loginID", $adminIDs)
                ->orderBy('FullName', 'asc')
                ->get();

            $NotificationModel = $query
                ->whereIn('loginIDto', $adminIDs)
                ->orderBy('PushNotificationID', 'desc')
                ->with(['notificationaddby', 'notificationsednto'])
                ->get();
        }
        return view('MyNotification', [
            'User' => $User,
            'NotificationModel' => $NotificationModel,
        ]);
    }

    public function sendNotificationToDevice(Request $request)
    {
        $deviceToken = $request->device_token;

        $message = CloudMessage::withTarget('token', $deviceToken)
            ->withNotification(Notification::create('Hello!', 'This is a push notification.'));

        try {
            Firebase::messaging()->send($message);
            return response()->json(['success' => true, 'message' => 'Notification sent']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function storeDeviceToken(Request $request)
    {
        DB::table('mst_fireuser')->updateOrInsert(
            ['loginID' => Session::get('loginID')],
            ['DeviceToken' => $request->userIDs, 'CreatedBy' => Session::get('FullName'), 'CreatedOn' => now()]
        );
        return response()->json(['status' => 'Token saved']);
    }

    public function sendToUser($userId)
    {
        $deviceToken = DB::table('device_tokens')->where('user_id', $userId)->value('token');

        if (!$deviceToken) {
            return response()->json(['error' => 'No token found']);
        }

        $message = CloudMessage::withTarget('token', $deviceToken)
            ->withNotification(Notification::create(
                'New Alert!',
                'You have a new message'
            ));

        Firebase::messaging()->send($message);

        return response()->json(['status' => 'Notification sent']);
    }
}