<?php



namespace App\Http\Controllers;



use App\Models\AdminLoginModel;
use App\Models\RoleModel;
use App\Models\ProductModel;
use App\Models\ProductUserModel;
use App\Models\LeadModel;
use App\Models\LeadTypeModel;
use App\Models\ReminderModel;
use App\Models\LeadStatusModel;
use App\Models\LeadCategoryModel;
use App\Models\AnnouncementModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;

use function PHPSTORM_META\elementType;

class AdminLoginController extends Controller
{
    public function index()
    {
        if (Session::has('loginID')) {
            return redirect('/dashboard');
        }
        else{
            return view('index');
        }
    }

    public function LoginCheck(Request $request)
    {
        $request->validate(
            [
                'username' => 'required',
                'password' => 'required'
            ]
        );
        $user = AdminLoginModel::where('UserName', $request['username'])->where('Passwords', $request['password'])->first();
        if ($user) { 
            $loginID = $user->loginID;
            $AdminLoginModel = AdminLoginModel::findOrFail($loginID);
            $AdminLoginModel->LastLoginDate = date('Y-m-d H:i:s');
            $AdminLoginModel->save();

            $firstLetterFirstName = substr($user->FullName, 0, 1);
            // Find the position of the space
            $spacePosition = strpos($user->FullName, ' ');
            // Get the first letter of the last name
            $firstLetterLastName = substr($user->FullName, $spacePosition + 1, 1);
            // Combine the first letters
            $firstLetters = $firstLetterFirstName . $firstLetterLastName;
            $RoleData = RoleModel::where('RoleID', $user->RoleID)->first();
            $request->session()->put('loginID', $user->loginID);
            $request->session()->put('ParentUserID', $user->ParentUserID);
            $request->session()->put('RoleID', $user->RoleID);
            $request->session()->put('RoleName', $RoleData->RoleName);
            $request->session()->put('UserName', $user->UserName);
            $request->session()->put('UserCode', $user->UserCode);
            $request->session()->put('FullName', $user->FullName);
            $request->session()->put('NameKeywords', $firstLetters);
            $request->session()->put('EmailID', $user->EmailID);
            $request->session()->put('PhoneNo', $user->PhoneNo);
            $request->session()->put('Image', $user->Image);
            $request->session()->put('MenuHide', $user->MenuHide);  
            $request->session()->put('IsDelete', $user->IsDelete);  
            $request->session()->put('TotalDayFollowUp', $user->TotalDayFollowUp);  
            return redirect('/dashboard');
        } else {                
            return back()->with('fail', 'Incorrcet username or password');
        }
    }

    public function AdminDashboardData()
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }  
        $roleID = Session::get('RoleID');             
        if($roleID == 5){
            $loginID = Session::get('ParentUserID');  
        }
        else{
            $loginID = Session::get('loginID');                 
        }

        function getFullTeamIDs($parentID) {
            $teamIDs = [$parentID];
            $children = AdminLoginModel::where('ParentUserID', $parentID)->pluck('loginID');

            foreach ($children as $childID) {
                $teamIDs = array_merge($teamIDs, getFullTeamIDs($childID));
            }
            return $teamIDs;
        }
        $adminIDs = getFullTeamIDs($loginID);

        $today = Carbon::today();
        // Base query
        $leadBaseQuery = LeadModel::whereIn('loginID', $adminIDs);

        // Total leads by category
        $TotalLeads = $leadBaseQuery->count();
        $TotalFressLeads = (clone $leadBaseQuery)->where('LeadStatusID', 1)->count();
        $TotalMeetingSLeads = (clone $leadBaseQuery)->where('LeadStatusID', 3)->count();
        $TotalFollowupLeads = (clone $leadBaseQuery)->where('LeadStatusID', 7)->count();

        // Today's leads
        $TotalTodayLeads = LeadModel::whereDate('PostedDate', $today)
            ->whereIn('loginID', $adminIDs)->count();

        $TotalTodayFressLeads = LeadModel::whereDate('PostedDate', $today)
            ->where('LeadStatusID', 1)
            ->whereIn('loginID', $adminIDs)->count();

        $TotalTodayMeetingSLeads = LeadModel::whereDate('FollowUp', $today)
            ->where('LeadStatusID', 3)
            ->whereIn('loginID', $adminIDs)->count();

        $TotalTodayFollowupLeads = LeadModel::whereDate('UpdatedOn', $today)
            ->where('LeadStatusID', 7)
            ->whereIn('loginID', $adminIDs)->count();
        $adminIDString = implode(',', $adminIDs); // Converts [1,2,3] → "1,2,3"

        // $leadStatusbarData = DB::table('mst_leaddata as ld')
        //     ->join('mst_leadstatusdata as ls', 'ld.LeadStatusID', '=', 'ls.LeadStatusID')
        //     ->select(
        //         'ls.LeadStatusID',
        //         'ls.LeadStatusName',
        //         'ls.LeadStatusClass',
        //         'ls.DisplayOrder',
        //         DB::raw('COUNT(ld.LeadStatusID) as TotalLeadStatusNameLead'),
        //         DB::raw("(SELECT COUNT(*) FROM mst_leaddata WHERE loginID IN (" . $adminIDString . ")) as TotalLeads")
        //     )
        //     ->whereIn('ld.loginID', explode(',', $adminIDString)) // safer than raw string
        //     ->groupBy(
        //         'ls.LeadStatusID',
        //         'ls.LeadStatusName',
        //         'ls.LeadStatusClass',
        //         'ls.DisplayOrder'
        //     )
        //     ->orderBy('ls.DisplayOrder', 'asc')
        //     ->get();

        $ProductData = DB::table('mst_leaddata as ld')
            ->join('mst_productdata as pd', 'ld.ProductID', '=', 'pd.ProductID')
            ->select(
                'pd.ProductID',
                'pd.ProductName',
                DB::raw('COUNT(ld.ProductID) as TotalLeadStatusNameLead'),
                DB::raw('(SELECT COUNT(*) FROM mst_leaddata WHERE loginID IN (' . implode(',', $adminIDs) . ')) as TotalLeads')
            )
            ->whereIn('ld.loginID', $adminIDs)
            ->groupBy('pd.ProductID', 'pd.ProductName')
            ->orderByRaw('TotalLeadStatusNameLead DESC') // Fixes the ordering on alias
            ->get();
        
        $leadStatusAgg = DB::select("
            SELECT 
                GROUP_CONCAT(LeadStatusID ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusID,
                GROUP_CONCAT(LeadStatusName ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusNames,
                GROUP_CONCAT(TotalLeadStatusNameLead ORDER BY DisplayOrder SEPARATOR ',') AS TotalLeadStatusCounts,
                GROUP_CONCAT(LeadStatusCode ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusCode
            FROM (
                SELECT 
                    ls.LeadStatusID,
                    ls.LeadStatusName,
                    ls.LeadStatusCode,
                    ls.DisplayOrder,
                    COUNT(ld.LeadStatusID) AS TotalLeadStatusNameLead
                FROM mst_leaddata ld
                JOIN mst_leadstatusdata ls ON ld.LeadStatusID = ls.LeadStatusID
                WHERE ld.loginID IN ($adminIDString)
                GROUP BY ls.LeadStatusID, ls.LeadStatusName, ls.LeadStatusCode, ls.DisplayOrder
                ORDER BY ls.DisplayOrder ASC
            ) AS Subquery
        ");
        if(intval($TotalLeads) > 0){
            $leadStatusIDs = ",".$leadStatusAgg[0]->LeadStatusID ?? '';
            $leadStatusNames = "Lead,".$leadStatusAgg[0]->LeadStatusNames ?? '';
            $leadStatusCounts = $TotalLeads.",".$leadStatusAgg[0]->TotalLeadStatusCounts ?? '';
            $LeadStatusCode = "#cedd43,".$leadStatusAgg[0]->LeadStatusCode ?? '';
        }
        else{
            $leadStatusIDs = '';
            $leadStatusNames = '';
            $leadStatusCounts = "";
            $LeadStatusCode = "";
        }

        $leadStatusAggToday = DB::select("
            SELECT 
                GROUP_CONCAT(LeadStatusID ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusID,
                GROUP_CONCAT(LeadStatusName ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusNames,
                GROUP_CONCAT(TotalLeadStatusNameLead ORDER BY DisplayOrder SEPARATOR ',') AS TotalLeadStatusCounts,
                GROUP_CONCAT(LeadStatusCode ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusCode
            FROM (
                SELECT 
                    ls.LeadStatusID,
                    ls.LeadStatusName,
                    ls.LeadStatusCode,
                    ls.DisplayOrder,
                    COUNT(ld.LeadStatusID) AS TotalLeadStatusNameLead
                FROM mst_leaddata ld
                JOIN mst_leadstatusdata ls ON ld.LeadStatusID = ls.LeadStatusID
                WHERE 
                    ld.loginID IN ($adminIDString)
                    AND DATE(ld.FollowUp) = CURDATE()
                GROUP BY ls.LeadStatusID, ls.LeadStatusName, ls.LeadStatusCode, ls.DisplayOrder
                ORDER BY ls.DisplayOrder ASC
            ) AS Subquery
        ");
        //dd($leadStatusAggToday);
        

        $ReminderAndNotes = ReminderModel::where('loginID', '=', $loginID)->where('PostedDate', '>=', now()) ->orderBy('PostedDate', 'asc') ->take(10) ->get();

        $LeadConverted = LeadModel::select(
                'mst_leaddata.loginID as LeadAssignedTo',
                'AssignedUser.FullName as FullName',
                'AssignedUser.Image',
                DB::raw('COUNT(*) AS TotalLeadStatusNameLead'),
                DB::raw('(SELECT COUNT(*) FROM mst_leaddata as t WHERE t.loginID = mst_leaddata.loginID) AS TotalAssignLead')
            )
        ->join('mst_userdata as AssignedUser', 'mst_leaddata.loginID', '=', 'AssignedUser.loginID')
        ->where('LeadStatusID', 7)
        ->groupBy('mst_leaddata.loginID', 'AssignedUser.FullName', 'AssignedUser.Image')
        ->orderByDesc('TotalLeadStatusNameLead')
        ->limit(10)
        ->get();
        
        
        $todayLead = LeadModel::whereIn('loginID', $adminIDs) ->whereDate('PostedDate', '>=', now())->get();
        
        $PageSize = $request['PageSize'] ?? "50";
        $overdueLeadsConut = LeadModel::whereIn('loginID', $adminIDs)->whereDate('FollowUp', '<', $today)->orderBy('FollowUp', 'asc')->get();
        $overdueLeads = LeadModel::whereIn('loginID', $adminIDs)->whereDate('FollowUp', '<', $today)->orderBy('FollowUp', 'asc')->paginate($PageSize);
        $upcomingLeads = LeadModel::whereIn('loginID', $adminIDs)->whereDate('FollowUp', '=', $today)->orderBy('FollowUp', 'asc')->get();

        $UserForAdd = AdminLoginModel::where("RoleID", ">", 2)->where("IsLead", "=", 1)->where("ActiveStatus", "=", 1)->whereIn('loginID', $adminIDs)->orderBy('FullName', 'asc')->get();
        $LeadStatusAdd = LeadStatusModel::where("LeadStatusID", ">", 1)->where("ActiveStatus", "=", 1)->orderBy('LeadStatusName', 'asc')->get();
        $LeadCategoryAdd = LeadCategoryModel::where("ActiveStatus", "=", 1)->orderBy('LeadCategoryName', 'asc')->get();

        $UserData = AdminLoginModel::whereIn('loginID', function($query) use ($adminIDs) {
                    $query->select('loginID')
                        ->from('mst_leaddata')
                        ->whereNotNull('loginID')
                        ->whereIn('loginID', $adminIDs);
                })
                ->where('RoleID', '>', 2)
                ->where('IsLead', '=', 1)
                ->orderBy('FullName', 'asc')
                ->get();

        $ProductForAdd = ProductModel::where("ProductID", ">", 0)
            ->where("ActiveStatus", "=", 1)
            ->orderBy('ProductName', 'asc')
            ->get();
        $LeadTypeModelAdd = LeadTypeModel::where("LeadTypeID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('LeadTypeName', 'asc')
                ->get();
        $Announcement = AnnouncementModel::where("ActiveStatus", "=", 1)->orderBy('AnnouncementID', 'desc')->take(5)->get();


       if (intval($upcomingLeads->count()) > 0) {
            $TodayleadStatusIDs    = "," . ($leadStatusAggToday[0]->LeadStatusID ?? '');
            $TodayleadStatusNames  = "Lead," . ($leadStatusAggToday[0]->LeadStatusNames ?? '');
            $TodayleadStatusCounts = $upcomingLeads->count() . "," . ($leadStatusAggToday[0]->TotalLeadStatusCounts ?? '');
            $TodayLeadStatusCode   = "#cedd43," . ($leadStatusAggToday[0]->LeadStatusCode ?? '');
        } else {
            $TodayleadStatusIDs    = $leadStatusAggToday[0]->LeadStatusID ?? '';
            $TodayleadStatusNames  = $leadStatusAggToday[0]->LeadStatusNames ?? '';
            $TodayleadStatusCounts = $leadStatusAggToday[0]->TotalLeadStatusCounts ?? '';
            $TodayLeadStatusCode   = $leadStatusAggToday[0]->LeadStatusCode ?? '';
        }

        return view('Dashboard', [
            'TotalLeads' => $TotalLeads,
            'TotalFressLeads' => $TotalFressLeads,
            'TotalMeetingSLeads' => $TotalMeetingSLeads,
            'TotalFollowupLeads' => $TotalFollowupLeads,
            'TotalTodayLeads' => $TotalTodayLeads,
            'TotalTodayFressLeads' => $TotalTodayFressLeads,
            'TotalTodayMeetingSLeads' => $TotalTodayMeetingSLeads,
            'TotalTodayFollowupLeads' => $TotalTodayFollowupLeads,
            'leadStatusIDs' => $leadStatusIDs,
            'leadStatusNames' => $leadStatusNames,
            'leadStatusCounts' => $leadStatusCounts,
            'LeadStatusCode' => $LeadStatusCode,
            'ReminderAndNotes' => $ReminderAndNotes,
            'LeadConverted' => $LeadConverted,
            'ProductData' => $ProductData,
            'todayLead' => $todayLead,
            'UserForAdd' => $UserForAdd,
            'LeadStatusAdd' => $LeadStatusAdd,
            'LeadCategoryAdd' => $LeadCategoryAdd,
            'overdueLeads' => $overdueLeads,
            'upcomingLeads' => $upcomingLeads,
            'UserData' => $UserData,
            'ProductForAdd' => $ProductForAdd,
            'LeadTypeModelAdd' => $LeadTypeModelAdd,
            'TodayleadStatusIDs' => $TodayleadStatusIDs,
            'TodayleadStatusNames' => $TodayleadStatusNames,
            'TodayleadStatusCounts' => $TodayleadStatusCounts,
            'TodayLeadStatusCode' => $TodayLeadStatusCode,
            'overdueLeadsConut' => $overdueLeadsConut,
            'Announcement' => $Announcement
        ]);
    }

    public function BindChartByAjax(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        $loginID = Session::get('loginID');

        // Helper function to recursively get all child team member IDs
        function getFullTeamIDChart($parentID) {
            $teamIDs = [$parentID];
            $children = AdminLoginModel::where('ParentUserID', $parentID)->pluck('loginID');

            foreach ($children as $childID) {
                $teamIDs = array_merge($teamIDs, getFullTeamIDChart($childID));
            }

            return $teamIDs;
        }

        $userIDs = $request->query('userIDs');
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        // If userIDs is empty, use full team under the logged-in user
        if (empty($userIDs)) {
            $UserIDs = getFullTeamIDChart($loginID);
        } else {
            // Convert input to array if it’s a string
            $UserIDs = is_array($userIDs) ? $userIDs : explode(',', $userIDs);
        }

        // Build base query
        $leadBaseQuery = LeadModel::whereIn('loginID', $UserIDs);

        if (!empty($startDate) && !empty($endDate)) {
            $leadBaseQuery->whereBetween('PostedDate', [$startDate, $endDate]);
        }

        $TotalLeads = $leadBaseQuery->count();

        // Prepare SQL with placeholders
        $placeholders = implode(',', array_fill(0, count($UserIDs), '?'));

        $sql = "
            SELECT
                GROUP_CONCAT(LeadStatusID ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusID, 
                GROUP_CONCAT(LeadStatusName ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusNames,
                GROUP_CONCAT(TotalLeadStatusNameLead ORDER BY DisplayOrder SEPARATOR ',') AS TotalLeadStatusCounts,
                GROUP_CONCAT(LeadStatusCode ORDER BY DisplayOrder SEPARATOR ',') AS LeadStatusCode
            FROM (
                SELECT
                    ls.LeadStatusID, 
                    ls.LeadStatusName,
                    ls.LeadStatusCode,
                    ls.DisplayOrder,
                    COUNT(ld.LeadStatusID) AS TotalLeadStatusNameLead
                FROM mst_leaddata ld
                JOIN mst_leadstatusdata ls ON ld.LeadStatusID = ls.LeadStatusID
                WHERE ld.loginID IN ($placeholders)
        ";

        $bindings = $UserIDs;

        if (!empty($startDate) && !empty($endDate)) {
            $sql .= " AND ld.PostedDate BETWEEN ? AND ?";
            $bindings[] = $startDate;
            $bindings[] = $endDate;
        }

        $sql .= "
                GROUP BY ls.LeadStatusID, ls.LeadStatusName, ls.LeadStatusCode, ls.DisplayOrder
                ORDER BY ls.DisplayOrder ASC
            ) AS Subquery
        ";

        $leadStatusAgg = DB::select($sql, $bindings);

        if ($TotalLeads > 0 && isset($leadStatusAgg[0])) {
            $leadStatusIDs = ",".$leadStatusAgg[0]->LeadStatusID ?? '';
            $leadStatusNames = "Lead," . ($leadStatusAgg[0]->LeadStatusNames ?? '');
            $leadStatusCounts = $TotalLeads . "," . ($leadStatusAgg[0]->TotalLeadStatusCounts ?? '');
            $LeadStatusCode = "#cedd43," . ($leadStatusAgg[0]->LeadStatusCode ?? '');
        } else {
            $leadStatusIDs = '';
            $leadStatusNames = '';
            $leadStatusCounts = '';
            $LeadStatusCode = '';
        }

        return response()->json([
            'leadStatusIDs' => $leadStatusIDs,
            'LeadStatusNames' => $leadStatusNames,
            'LeadStatusCounts' => $leadStatusCounts,
            'LeadStatusColors' => $LeadStatusCode,
            'TotalLeads' => $TotalLeads,
        ]);
    }
    

    public function BindScheduleByAjax(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');
        $loginID = Session::get('loginID');
        if ($startDate != "" && $endDate != "") {
        // Build the base query
            $query = ReminderModel::query();

            if (!empty($startDate) && !empty($endDate)) {
                 $query->whereBetween('PostedDate', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
                ]);
            } else {
                // Default to future reminders from today onwards
                $query->whereBetween('PostedDate', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ]);
            }

            $ReminderAndNotes = $query->where('loginID', '=', $loginID)->orderBy('PostedDate', 'asc')
                                    ->take(10)
                                    ->get();
        }
        else{
            $ReminderAndNotes = ReminderModel::where('loginID', '=', $loginID)->where('PostedDate', '>=', now()) ->orderBy('PostedDate', 'asc') ->take(10) ->get();
        }

        return response()->json([
            'ReminderAndNotes' => $ReminderAndNotes
        ]);
    }

    public function BindTotalConvertByAjax(Request $request)
    {
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');
        if ($startDate != "" && $endDate != "") {
             $LeadConverted = LeadModel::select(
                'mst_leaddata.loginID as LeadAssignedTo',
                'AssignedUser.FullName as FullName',
                'AssignedUser.Image',
                DB::raw('COUNT(*) AS TotalLeadStatusNameLead'),
                DB::raw('(SELECT COUNT(*) FROM mst_leaddata as t WHERE t.loginID = mst_leaddata.loginID) AS TotalAssignLead')
            )
            ->join('mst_userdata as AssignedUser', 'mst_leaddata.loginID', '=', 'AssignedUser.loginID')
            ->where('mst_leaddata.LeadStatusID', 7)
            ->whereBetween('mst_leaddata.UpdatedOn', [$startDate, $endDate]) // Filter by date range
            ->groupBy('mst_leaddata.loginID', 'AssignedUser.FullName', 'AssignedUser.Image')
            ->orderByDesc('TotalLeadStatusNameLead')
            ->limit(10)
            ->get();
        }
        else{
            $LeadConverted = LeadModel::select(
                    'mst_leaddata.loginID as LeadAssignedTo',
                    'AssignedUser.FullName as FullName',
                    'AssignedUser.Image',
                    DB::raw('COUNT(*) AS TotalLeadStatusNameLead'),
                    DB::raw("(SELECT COUNT(*) FROM mst_leaddata as t WHERE t.loginID = mst_leaddata.loginID AND t.UpdatedOn BETWEEN '$startDate' AND '$endDate') AS TotalAssignLead")
                )
            ->join('mst_userdata as AssignedUser', 'mst_leaddata.loginID', '=', 'AssignedUser.loginID')
            ->where('LeadStatusID', 7)
            ->groupBy('mst_leaddata.loginID', 'AssignedUser.FullName', 'AssignedUser.Image')
            ->orderByDesc('TotalLeadStatusNameLead')
            ->limit(10)
            ->get();
        }

        return response()->json([
            'LeadConverted' => $LeadConverted
        ]);
    }

    public function updateMenuHide(Request $request)
    {
        $loginID = $request->input('loginID');
        $menuHide = $request->input('menuHide');
        // Assuming your user table has a MenuHide field
        DB::table('mst_userdata') // or your users table
            ->where('loginID', $loginID)
            ->update(['MenuHide' => $menuHide]);
        // Update session value
        session(['MenuHide' => $menuHide]);
        return response()->json(['success' => true]);
    }

    public function Logout(){

        if(Session::has('loginID'))
        {
            Session::pull('loginID');
            Session::pull('ParentUserID');
            Session::pull('RoleID');
            Session::pull('RoleName');
            Session::pull('UserName');
            Session::pull('UserCode');
            Session::pull('FullName');
            Session::pull('NameKeywords');
            Session::pull('EmailID');
            Session::pull('PhoneNo');
            Session::pull('Image');
            Session::pull('MenuHide');
            Session::pull('IsDelete');
            return redirect('/login');

        }

    }    

    public function UpdatePassword(Request $request)
    {
        //dd($request);
        if (Session::has('loginID')) {
            $request->validate(
                [
                    'oldPassword' => 'required',
                    'newPassword' => 'required|min:6|confirmed',
                    'newPassword_confirmation' => 'required|min:6'
                ]
            );
            $updatePassword = AdminLoginModel::where('Passwords', $request->input('oldPassword'))->where('loginID', Session::get('loginID'))->first();
            if (!$updatePassword) {
                return back()->with('fail_password', 'Invalid old password, Please enter the correct old password.');
            } else {
                $updated = AdminLoginModel::where('Passwords', $request->input('oldPassword'))
                    ->where('loginID', Session::get('loginID'))
                    ->where('ActiveStatus', 1)
                    ->update(["Passwords" => $request->input('newPassword')]);

                if (!$updated) {
                    return back()->with('fail_password', 'Some error occurred, Please try again later.');
                } else {
                    return back()->with('Done', 'Password changed successfully.');
                }
            }
        }
        else {
            return redirect('/login');
        }
    }

    public function ManageUserList(Request $request)
    {
        if (Session::has('loginID')) {  
                    
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }          
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $IsLead = $request['IsLead'] ?? "";
            $Role = $request['Role'] ?? "";
            $ReportingManager = $request['ReportingManager'] ?? "";  
            $search = $request['search'] ?? "";          
            $query = AdminLoginModel::query();
            $RoleData = RoleModel::Where("RoleID", ">", 1)->Where("ActiveStatus", "=", 1)->orderBy('RoleID', 'asc')->get();
            $ReportingManagerData = AdminLoginModel::orderBy('FullName', 'Asc')->get();
            if($ReportingManager != ""){
                $query->where('ParentUserID','=', intval($ReportingManager));
            }
            if($Role != ""){
                $query->where('RoleID','=', intval($Role));
            }
            if($ActiveStatus != ""){
                $query->where('ActiveStatus','=', intval($ActiveStatus));
            }
            if($IsLead != ""){
                $query->where('IsLead','=', intval($IsLead));
            }
            if($search != ""){
                $query->where('UserCode', 'LIKE', "%$search%")->orWhere('FullName', 'LIKE', "%$search%")->orWhere('EmailID', 'LIKE', "%$search%")->orWhere('PhoneNo', 'LIKE', "%$search%");
            }
            $Team = $query->Where("loginID", ">", 1)->orderBy('loginID', 'desc')->with('roledd')->paginate($PageSize);
            return view('ManageAdminUserData', ['Team'=>$Team, 'RoleData'=>$RoleData, 'ReportingManagerData'=>$ReportingManagerData]);
        }
        else{
            return redirect('/login');
        }
    }

    public function GetUserListData()
    {
        $query = AdminLoginModel::query();
        $Team = $query->Where("loginID", ">", 1)->orderBy('loginID', 'desc')->with('roledd')->get();
        return ['Team' => $Team];
    }

    private function generateRandomPassword($length = 6)
    {
        return substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789'), 0, $length);
    }

    public function FillData(Request $request)
    {
        if (Session::has('loginID')) {          
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }
            $id = $request['UserID'] ?? "";
            $Role = RoleModel::Where("RoleID", ">", 1)->Where("ActiveStatus", "=", 1)->orderBy('RoleID', 'asc')->get();
            $Team = AdminLoginModel::orderBy('FullName', 'Asc')->get();
            $Product = ProductModel::orderBy('ProductName', 'Asc')->get();
            if($id  != "") {
                $User = AdminLoginModel::findOrFail($id);
                $ProductUser = ProductUserModel::where('loginID', $id)->pluck('ProductID')->toArray();
                return view('AddUpdAdminUserData', ['User'=>$User, 'ProductUser'=>$ProductUser, 'Role'=>$Role, 'Team'=>$Team, 'Product'=>$Product]);
            }
            else{                
                return view('AddUpdAdminUserData', ['Role'=>$Role, 'Team'=>$Team, 'Product'=>$Product]);
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function SaveNewUser(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'ParentUserID' => 'required|integer',
            'RoleID' => 'required|integer',
            'UserGender' => 'required|string',
            'FullName' => 'required|string',
            'EmailID' => 'required|email',
            'PhoneNo' => 'required|digits:10',
        ]);
        // Check for duplicate user
        $existingUser = AdminLoginModel::where('UserName', $request->input('FullName'))
            ->orWhere('EmailID', $request->input('EmailID'))
            ->orWhere('PhoneNo', $request->input('PhoneNo'))
            ->first();
        if ($existingUser) {
            return redirect('/add-upd-user-list')->with('fail', 'User already exists with same details.');
        }
        // Create new admin user
        $AdminLogin = new AdminLoginModel();
        $AdminLogin->ParentUserID = $request->input('ParentUserID');
        $AdminLogin->RoleID = $request->input('RoleID');
        $AdminLogin->UserGender = $request->input('UserGender');
        $AdminLogin->FullName = $request->input('FullName');
        $AdminLogin->EmailID = $request->input('EmailID');
        $AdminLogin->PhoneNo = $request->input('PhoneNo');
        $AdminLogin->FullAddress = $request->input('FullAddress');
        $AdminLogin->RegisterDate = now();
        $AdminLogin->LastLoginDate = null;
        $AdminLogin->TotalDayFollowUp = $request->input('TotalDayFollowUp') == '' ? 0 : $request->input('TotalDayFollowUp');
        $AdminLogin->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $AdminLogin->IsLead = $request->input('IsLead') == 'on' ? 1 : 0;
        $AdminLogin->IsDelete = $request->input('IsDelete') == 'on' ? 1 : 0;
        $AdminLogin->CreatedBy = Session::get('FullName');
        $AdminLogin->CreatedOn = now();
        $AdminLogin->MenuHide = 0;
        if ($request->hasFile('Image') && $request->file('Image')->isValid()) {
            $imageName = time() . '.' . $request->file('Image')->getClientOriginalExtension();
            $request->file('Image')->move(('OnlineImages/UserImages'), $imageName);
            $AdminLogin->Image = $imageName;
        }
        $AdminLogin->save();
        $userID = $AdminLogin->loginID;
        $generatedUsername = strtoupper(str_replace(' ', '.', $request->input('FullName')) . '.UB');
        $generatedPassword = $this->generateRandomPassword(6);
        if ($userID > 1000) {
            $userCode = 'UB' . $userID;
        } elseif ($userID > 100) {
            $userCode = 'UB000' . $userID;
        } elseif ($userID > 10) {
            $userCode = 'UB0000' . $userID;
        } else {
            $userCode = 'UB00000' . $userID;
        }
        $AdminLogin->UserCode = $userCode;
        $AdminLogin->UserName = $generatedUsername;
        $AdminLogin->Passwords = $generatedPassword;
        $AdminLogin->save();
        $UserBox = $request->input('UserBox', []);
        foreach ($UserBox as $value) {
            $ProjectUser = new ProductUserModel();
            $ProjectUser->ProductID = intval($value);
            $ProjectUser->loginID = intval($userID);
            $ProjectUser->save();
        }
        DB::table('mst_adminhistorydata')->insert([
            'loginID' => $userID,
            'HistoryStatus' => 'Add',
            'HistoryAction' => 'New Record',
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new team member',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a new team member named- ' . $request->input('FullName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-user-list')->with('success', 'Team member profile added successfully!');
    } 
    
    public function UpdateNewUser(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'ParentUserID' => 'required|integer',
            'RoleID' => 'required|integer',
            'UserGender' => 'required|string',
            'FullName' => 'required|string',
            'EmailID' => 'required|email',
            'PhoneNo' => 'required|digits:10',
        ]);
        $existingUser = AdminLoginModel::where('loginID', '!=', $id)
            ->where(function($query) use ($request) {
                $query->where('UserName', $request->input('FullName'))
                    ->orWhere('EmailID', $request->input('EmailID'))
                    ->orWhere('PhoneNo', $request->input('PhoneNo'));
            })
            ->first();

        if ($existingUser) {
            return redirect('/manage-user-list')->with('fail', 'User already exists with same details.');
        }       
        $AdminLogin = AdminLoginModel::findOrFail($id);
        $AdminLogin->ParentUserID = $request->input('ParentUserID');
        $AdminLogin->RoleID = $request->input('RoleID');
        $AdminLogin->UserGender = $request->input('UserGender');
        $AdminLogin->FullName = $request->input('FullName');
        $AdminLogin->EmailID = $request->input('EmailID');
        $AdminLogin->PhoneNo = $request->input('PhoneNo');
        $AdminLogin->FullAddress = $request->input('FullAddress');
        $AdminLogin->UserName = $request->input('UserName');
        $AdminLogin->Passwords = $request->input('Passwords');
        $AdminLogin->TotalDayFollowUp = $request->input('TotalDayFollowUp') == '' ? 0 : $request->input('TotalDayFollowUp');
        $AdminLogin->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $AdminLogin->IsLead = $request->input('IsLead') == 'on' ? 1 : 0;
        $AdminLogin->IsDelete = $request->input('IsDelete') == 'on' ? 1 : 0;
        $AdminLogin->UpdatedBy = Session::get('FullName');
        $AdminLogin->UpdatedOn = now();
        if ($request->hasFile('Image') && $request->file('Image')->isValid()) {
            $imageName = time() . '.' . $request->file('Image')->getClientOriginalExtension();
            $request->file('Image')->move(('OnlineImages/UserImages'), $imageName);
            $AdminLogin->Image = $imageName;
        }
        $AdminLogin->save();        
        $ProductUserDelete = ProductUserModel::where('loginID', $id);
        $ProductUserDelete->delete();
        $UserBox = $request->input('UserBox', []);
        foreach ($UserBox as $value) {
            $ProjectUser = new ProductUserModel();
            $ProjectUser->ProductID = intval($value);
            $ProjectUser->loginID = intval($id);
            $ProjectUser->save();
        }
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Update team member profile',
            'PushNotificationMessage' => Session::get('FullName') . ' has updated a team member profile with the name - ' . $request->input('FullName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-user-list')->with('success', 'Team member profile updated successfully!');
    }

    public function FillProfile()
    {
        if (Session::has('loginID')) {          
            $roleID = Session::get('RoleID');
            if(intval($roleID) == 1){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }
            $id =Session::get('loginID');
            if($id  != "") {
                $User = AdminLoginModel::findOrFail($id);
                return view('UserProfile', ['User'=>$User]);
            }
            else{                
                return redirect('/dashboard')->with('fail', 'Your Profile is not fond.!!');
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function UpdateProfile(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) == 1){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $id =Session::get('loginID');
        $AdminLogin = AdminLoginModel::findOrFail($id);
        $AdminLogin->FullAddress = $request->input('FullAddress');
        $AdminLogin->UpdatedBy = Session::get('FullName');
        $AdminLogin->UpdatedOn = now();
        if ($request->hasFile('Image') && $request->file('Image')->isValid()) {
            $imageName = time() . '.' . $request->file('Image')->getClientOriginalExtension();
            $request->file('Image')->move(('OnlineImages/UserImages'), $imageName);
            $AdminLogin->Image = $imageName;
            $request->session()->put('Image', $imageName);
        }
        $AdminLogin->save();
        DB::table('mst_adminhistorydata')->insert([
            'loginID' => $id,
            'HistoryStatus' => 'Update',
            'HistoryAction' => 'Update Profile',
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);  
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Update Profile',
            'PushNotificationMessage' => Session::get('FullName') . ' has updated a profile with the name - ' . $request->input('FullName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return back()->with('success', 'Your profile updated successfully!');
    }
}

