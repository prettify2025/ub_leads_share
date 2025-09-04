<?php

namespace App\Http\Controllers;

use App\Models\ReminderModel;
use App\Models\LeadModel;
use App\Models\PushNotificationModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\FirebaseNotificationService;
use Illuminate\Support\Facades\Session;

class AutoSchedulerController extends Controller
{
    public function AutoSchedulerReminder()
    {
        $now = Carbon::now(); // current time in your app timezone
        $today = Carbon::today(); // current date

        // Match these offsets from now
        $timeOffsets = [5, 3, 1]; // in minutes -, 10, 20, 30
        $matchedReminders = collect();

        foreach ($timeOffsets as $minutesBefore) {
            $targetTime = $now->copy()->addMinutes($minutesBefore)->setSeconds(0);

            // Find reminders scheduled for this exact time
            $reminders = ReminderModel::whereDate('PostedDate', $today)
                ->whereTime('PostedDate', $targetTime->format('H:i:00'))
                ->get();

            $matchedReminders = $matchedReminders->merge($reminders);
        }
        // Send Firebase notifications
        foreach ($matchedReminders as $reminder) {
            $message = $reminder->ReminderDescription . " on " . $reminder->PostedDate ?? 'You have a scheduled reminder.';

            // Fetch lead/user info (adjust according to your schema)
            $userData = DB::table('mst_userdata')->where('loginID', $reminder->loginID)->first();

            if ($userData) {
                $firebaseUserData = DB::table('mst_fireuser')
                    ->select('FirebaseUserID', 'loginID', 'DeviceToken')
                    ->where('loginID', $userData->loginID)
                    ->first();

                if ($firebaseUserData && $firebaseUserData->DeviceToken) {
                    $token = $firebaseUserData->DeviceToken;
                    $tokenuser = $userData->FullName ?? 'User'; // fallback if name not found

                    $firebase = new FirebaseNotificationService();
                    $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($message));
                }
            }
        }
        return response()->json([
            'status' => 'success',
            'count' => $matchedReminders->count(),
            'data' => $matchedReminders
        ]);
    }

    public function AutoSchedulerReminderSnooz()
    {
        $loginID = Session::get('loginID', 0);
        $now = Carbon::now();
        $timeOffsets = [5, 3, 1];;
        $matchedReminders = collect();

        foreach ($timeOffsets as $minutesBefore) {
            $targetTime = $now->copy()->addMinutes($minutesBefore)->setSeconds(0);

            $reminders = ReminderModel::where("ReminderOff", '0')
                ->where("loginID", $loginID)
                ->whereBetween('PostedDate', [
                    $targetTime->copy()->subMinute()->format('Y-m-d H:i:s'),
                    $targetTime->copy()->addMinute()->format('Y-m-d H:i:s')
                ])
                ->get();

            $matchedReminders = $matchedReminders->merge($reminders);
        }

        // Send Firebase notifications
        foreach ($matchedReminders as $reminder) {
            $message = $reminder->ReminderDescription . " on " . $reminder->PostedDate ?? 'You have a scheduled reminder.';

            // Fetch lead/user info (adjust according to your schema)
            $userData = DB::table('mst_userdata')->where('loginID', $reminder->loginID)->first();

            if ($userData) {
                $firebaseUserData = DB::table('mst_fireuser')
                    ->select('FirebaseUserID', 'loginID', 'DeviceToken')
                    ->where('loginID', $userData->loginID)
                    ->first();

                if ($firebaseUserData && $firebaseUserData->DeviceToken) {
                    $token = $firebaseUserData->DeviceToken;
                    $tokenuser = $userData->FullName ?? 'User'; // fallback if name not found

                    $firebase = new FirebaseNotificationService();
                    $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($message));
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'count' => $matchedReminders->count(),
            'data' => $matchedReminders
        ]);
    }

    public function StopReminderSnooz($id)
    {
        $ReminderModel = ReminderModel::find($id);
        $ReminderModel->ReminderOff = 1;
        $ReminderModel->save();
        return response()->json(['status' => 'success']);
    }

    public function SnoozeReminder($id)
    {
        $ReminderModel = ReminderModel::find($id);
        if ($ReminderModel) {
            // Add 10 minutes to PostedDate
            $ReminderModel->PostedDate = Carbon::parse($ReminderModel->PostedDate)->addMinutes(10);
            $ReminderModel->save();
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'Reminder not found']);
    }

    public function IsReadNow()
    {
        PushNotificationModel::where('loginIDTo', Session::get('loginID'))
            ->update([
                'IsRead' => 1,
                'UpdatedBy' => Session::get('FullName'),
                'UpdatedOn' => now()
            ]);
        return response()->json(['status' => 'Done']);
    }
}