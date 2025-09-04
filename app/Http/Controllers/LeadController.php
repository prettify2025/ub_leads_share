<?php

namespace App\Http\Controllers;

use App\Models\LeadModel;
use App\Models\LeadOtherParameterModel;
use App\Models\AdminLoginModel;
use App\Models\LeadContactHistoryModel;
use App\Models\LeadStatusModel;
use App\Models\LeadCategoryModel;
use App\Models\LeadHistoryModel;
use App\Models\LeadTypeModel;
use App\Models\ProductModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Services\FirebaseNotificationService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    public function ManageLeadList(Request $request)
    {
        if (Session::has('loginID')) {            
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
            //dd($adminIDs);

            
            $startDate = $request['Start'] ?? "";
            $endDate = $request['End'] ?? "";         
            $TodayFilter = $request['Today'] ?? "";                  
            $Convert = $request['Convert'] ?? "";       
            $AllFilter = $request['All'] ?? "";
            $Transferred = $request['Transferred'] ?? "";
            if($TodayFilter == "Yes" && $startDate == "" && $endDate == ""){
                $today = Carbon::today();
                $startDate = $request['Start'] ?? $today->toDateString();
                $endDate = $request['End'] ?? $today->toDateString();
            }
            $PageSize = $request['PageSize'] ?? "25";
            $search = $request['search'] ?? "";
            $Status = $request->input('Status', []);
            $Product = $request->input('Segment', []);
            $User = $request->input('User', []);
            $Source = $request->input('Source', []);
            $Type = $request->input('Type', []);
            $State = $request->input('State', []);
            $Category = $request->input('Category', []);
            //dd($Source );
            if (!empty($User)) {
                $query = LeadModel::query()->whereIn('loginID', $User);
            }
            else{
                $query = LeadModel::query()->whereIn('loginID', $adminIDs);
            }
            if (!empty($Status)) {
                $query->whereIn('LeadStatusID', $Status);
            }
            if (!empty($Product)) {
                $query->whereIn('ProductID', $Product);
            }
            if (!empty($Source)) {
                $query->whereIn('LeadTypeID', $Source);
            }
            if (!empty($Type)) {
                $query->whereIn('LeadFor', $Type);
            }
            if (!empty($State)) {
                $query->whereIn('StateName', $State);
            }
            if (!empty($Category)) {
                $query->whereIn('LeadCategoryID', $Category);
            }
            if ($Transferred != "" && $Transferred == "Yes") {
                $query->where('IsShift', "=", 1);
            }
            if (!empty($startDate) && !empty($endDate)) {
                if($AllFilter == "Yes"){
                    $query->whereDate('PostedDate', Carbon::parse($startDate));
                }
                else if($Convert == "Yes"){
                    $query->whereDate('UpdatedOn', Carbon::parse($startDate));
                }
                else{
                    if ($startDate === $endDate) {
                    // If both are same day, use whereDate
                        $query->whereDate('FollowUp', Carbon::parse($startDate));
                    } else {
                        // For date ranges
                        $query->whereBetween('FollowUp', [
                            Carbon::parse($startDate)->startOfDay(),
                            Carbon::parse($endDate)->endOfDay()
                        ]);
                    }
                }                
            }
            else{
                if($TodayFilter == "Overdue"){
                    $today = Carbon::today();
                    $query->whereDate('FollowUp', '<', $today);
                }
            }
            if ($search != "") {
                $query->where(function ($q) use ($search) {
                    $q->where('LeadFullName', 'LIKE', "%$search%")
                    ->orWhere('LeadMobileNo', 'LIKE', "%$search%")
                    ->orWhere('LeadEmailID', 'LIKE', "%$search%")
                    ->orWhere('LeadUniqueID', 'LIKE', "%$search%")
                    ->orWhere('LeadCompanyName', 'LIKE', "%$search%")
                    ->orWhereHas('contacthistorydata', function ($subQuery) use ($search) {
                        $subQuery->where('LeadContactName', 'LIKE', "%$search%")
                                ->orWhere('LeadContactPhone', 'LIKE', "%$search%");
                    });
                });
            }
            if($TodayFilter == "Overdue"){
                $LeadData = $query->where("LeadID", ">", 0)
                ->orderBy('FollowUp', 'asc')
                ->paginate($PageSize);
            }
            else{
                $LeadData = $query->where("LeadID", ">", 0)
                ->orderBy('LeadID', 'desc')
                ->paginate($PageSize);
            }

            // Dropdowns for shifting, assigning, etc.
            $UserForAdd = AdminLoginModel::where("RoleID", ">", 2)
                ->where("IsLead", "=", 1)
                ->where("ActiveStatus", "=", 1)
                ->whereIn('loginID', $adminIDs)
                ->orderBy('FullName', 'asc')
                ->get();

            $ProductForAdd = ProductModel::where("ProductID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('ProductName', 'asc')
                ->get();

            $LeadStatusAdd = LeadStatusModel::where("LeadStatusID", ">", 1)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('LeadStatusName', 'asc')
                ->get();

            $LeadCategoryAdd = LeadCategoryModel::where("ActiveStatus", "=", 1)
                ->orderBy('LeadCategoryName', 'asc')
                ->get();
            $LeadTypeModelAdd = LeadTypeModel::where("LeadTypeID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('LeadTypeName', 'asc')
                ->get();

            // Dropdowns for shifting, assigning, etc.
            $UserData = AdminLoginModel::where("RoleID", ">", 1)->where("IsLead", "=", 1)->whereIn('loginID', $adminIDs)->orderBy('FullName', 'asc')->get();
            $ProductData = ProductModel::orderBy('ProductName', 'asc')->get();
            $LeadStatusData = LeadStatusModel::orderBy('LeadStatusName', 'asc')->get();
            $LeadCategoryData = LeadCategoryModel::orderBy('LeadCategoryName', 'asc')->get();
            $LeadTypeModelData = LeadTypeModel::orderBy('LeadTypeName', 'asc')->get();

            // Final view response
            return view('LeadManagmentSystem.ManageLedasEnquiryData', [
                'LeadData' => $LeadData,
                'UserData' => $UserData,
                'ProductData' => $ProductData,
                'LeadStatusData' => $LeadStatusData,
                'LeadCategoryData' => $LeadCategoryData,
                'LeadTypeModelData' => $LeadTypeModelData,
                'UserForAdd' => $UserForAdd,
                'ProductForAdd' => $ProductForAdd,
                'LeadStatusAdd' => $LeadStatusAdd,
                'LeadCategoryAdd' => $LeadCategoryAdd,
                'LeadTypeModelAdd' => $LeadTypeModelAdd
            ]);
        }
        else{
            return redirect('/login');
        }
    }

    public function ManageLeadData(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }    
        $id = $request['lead'] ?? "";
        if($id == ""){
            return redirect('/manage-leads-enquiry-deatils')->with('fail', 'Please select valid lead data.');
        }

        $previousUrl = url()->previous();
        if (strpos($previousUrl, 'manage-leads-enquiry-deatils?lead=') === false) {
            $request->session()->put('PreviousUrl', $previousUrl);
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
        $leadData = LeadModel::with('assignedUser', 'product', 'status', 'category', 'history', 'otherdata', 'contacthistorydata')
            ->where("LeadUniqueID", $id)
            ->first();
        if (!$leadData) {
            return redirect('/manage-leads-enquiry-deatils')->with('fail', 'Lead not found.');
        }
        // 5. Authorization check: is lead assigned to an allowed user?
        if (!in_array($leadData->loginID, $adminIDs)) {
            return redirect('/manage-leads-enquiry')->with('fail', 'You are not authorized to access this lead.');
        }
        $LeadStatusAdd = LeadStatusModel::Where("LeadStatusID", ">", 1)->Where("ActiveStatus", "=", 1)->orderBy('LeadStatusName', 'asc')->get();
        $LeadCategoryAdd = LeadCategoryModel::where("ActiveStatus", "=", 1)
            ->orderBy('LeadCategoryName', 'asc')
            ->get();
        // Dropdowns for shifting, assigning, etc.
        $UserForAdd = AdminLoginModel::where("RoleID", ">", 2)
            ->where("IsLead", "=", 1)
            ->where("ActiveStatus", "=", 1)
            ->whereIn('loginID', $adminIDs)
            ->orderBy('FullName', 'asc')
            ->get();

        $LeadTypeAdd = LeadTypeModel::where("LeadTypeID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('LeadTypeName', 'asc')
                ->get();

        $ProductForAdd = ProductModel::where("ProductID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('ProductName', 'asc')
                ->get();
        if (!$request->session()->has('lead_previous_url')) {
            $request->session()->put('lead_previous_url', url()->previous());
        }

        return view('LeadManagmentSystem.ManageLedasEnquiryDetails', [
            'LeadData' => $leadData,
            'LeadStatusAdd' => $LeadStatusAdd,
            'LeadCategoryAdd' => $LeadCategoryAdd,
            'UserForAdd' => $UserForAdd,
            'ProductForAdd' => $ProductForAdd,
            'LeadTypeAdd' => $LeadTypeAdd
        ]);
    }   
    
    public function SaveNewLead(Request $request)
    {
        if (!Session::has('loginID')) {
            return response()->json(['success' => false, 'message' => 'Not logged in'], 401);
        }
        //return response()->json(['success' => false, 'message' => $request->input('AddDuplicateLead')], 401);
        //dd($request);
        $validator = Validator::make($request->all(), [
            'LeadType' => 'required|integer',
            'LeadFor' => 'required',
            'loginID' => 'required|integer',
            'ProductID' => 'required|integer',
            'LeadCategoryID' => 'required|integer',
            'AddLeadStatusID' => 'required|integer',
            //'LeadCompanyName' => 'required|string',
            //'LeadFullName' => 'required|string',
            //'LeadEmailID' => 'required|email',
            'LeadMobileNo' => 'required',
            'SaveNewDateRangeForApply' => 'required',
            // 'StateName' => 'required',
            // 'FullAddress' => 'required'
        ]);

        if ($validator->fails()) {
            // Get failed field names
            //$failedFields = implode(', ', array_keys($validator->failed()));
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        //dd($request->input('SaveNewDateRangeForApply'));
        if ($request->input('SaveNewDateRangeForApply') != "") {
            $TotalDayFollowUp = Session::get('TotalDayFollowUp');
            $date = \Carbon\Carbon::createFromFormat('Y-m-d', trim($request->input('SaveNewDateRangeForApply')))->format('Y-m-d');
            
            $TotalFindDayFollowUp = LeadModel::whereDate('FollowUp', $date)
                ->where('loginID', Session::get('loginID'))
                ->count();
            //dd($TotalFindDayFollowUp);
            if (intval($TotalFindDayFollowUp) >= intval($TotalDayFollowUp)) {
                return response()->json(['success' => false, 'message' => 'Follow Up date limit exceeded.'], 401);
            }
        }

        if ($request->input('AddDuplicateLead') == "0") {       
            $existingInLeads = LeadModel::where('LeadMobileNo', $request->input('LeadMobileNo'))->first();
            $existingUserContact = LeadContactHistoryModel::where('LeadContactPhone', $request->input('LeadMobileNo'))->first();
            if ($existingInLeads || $existingUserContact) {
                if ($existingInLeads) {   
                    $MsgError = $request->input('LeadMobileNo').' this mobile no. lead already exists in '.$existingInLeads->assignedUser->FullName.' panel';             
                    return response()->json(['success' => false, 'message' => $MsgError], 401);
                } 
                elseif ($existingUserContact) {
                    $Lead2 = LeadModel::find($existingUserContact->LeadID);
                    $MsgError = $request->input('LeadMobileNo').' this mobile no. lead already exists in '.$Lead2->assignedUser->FullName.' panel'; 
                    return response()->json(['success' => false, 'message' => $MsgError], 401);
                } 
                else {
                    return response()->json(['success' => false, 'message' => 'Lead already exists with same details.'], 401);
                }
            }

            if($request->input('LeadEmailID') != ""){
                $existingInLeads1 = LeadModel::where('LeadEmailID', $request->input('LeadEmailID'))->first();
                $existingUserContact1 = LeadContactHistoryModel::where('LeadContactEmail', $request->input('LeadEmailID'))->first();
                
                if ($existingInLeads1) {   
                    $MsgError = $request->input('LeadEmailID'). ' this email id lead already exists in '.$existingInLeads1->assignedUser->FullName.' panel';             
                    return response()->json(['success' => false, 'message' => $MsgError], 401);
                } 
                elseif ($existingUserContact1) {
                    $Lead2 = LeadModel::find($existingUserContact1->LeadID);
                    $MsgError = $request->input('LeadEmailID'). ' this email id lead already exists in '.$Lead2->assignedUser->FullName.' panel'; 
                    return response()->json(['success' => false, 'message' => $MsgError], 401);
                } 
                else {
                    return response()->json(['success' => false, 'message' => 'Lead already exists with same details.'], 401);
                }
            }
        }
        // else{            
        //     return response()->json(['success' => false, 'message' => $request->input('AddDuplicateLead')], 401); 
        // }

        // Get product name
        $product = ProductModel::find($request->input('ProductID'));
        $ProductName = $product ? $product->ProductName : '';

        // Create lead
        $LeadAddNew = new LeadModel();
        $LeadAddNew->loginID = $request->input('loginID');
        $LeadAddNew->LeadStatusID = $request->input('AddLeadStatusID');
        $LeadAddNew->ProductID = $request->input('ProductID');
        $LeadAddNew->LeadCategoryID = $request->input('LeadCategoryID');
        $LeadAddNew->ProductName = $ProductName;
        $LeadAddNew->LeadTypeID = $request->input('LeadType');
        $LeadAddNew->LeadFor = $request->input('LeadFor');
        $LeadAddNew->LeadCompanyName = $request->input('LeadCompanyName');
        $LeadAddNew->LeadFullName = $request->input('LeadFullName');
        $LeadAddNew->LeadEmailID = $request->input('LeadEmailID');
        $LeadAddNew->LeadMobileNo = $request->input('LeadMobileNo');
        $LeadAddNew->LeadMessage = $request->input('LeadMessage');
        $LeadAddNew->Lead_Remarks = $request->input('LeadMessage');
        $LeadAddNew->FollowUp = $request->input('SaveNewDateRangeForApply');
        $LeadAddNew->StateName = $request->input('StateName');
        $LeadAddNew->FullAddress = $request->input('FullAddress');
        $LeadAddNew->NoOfUniforms = $request->input('NoOfUniforms');
        $LeadAddNew->AdditionalNote = $request->input('AdditionalNote');
        $LeadAddNew->CreatedBy = Session::get('FullName');
        $LeadAddNew->CreatedOn = now();
        $LeadAddNew->PostedDate = now();
        $LeadAddNew->IsShift = 0;
        //dd($LeadAddNew);
        $LeadAddNew->save();
        // Generate LeadUniqueID
        $leadID = $LeadAddNew->LeadID;
        $leadType = $request->input('LeadType');
        $leadFor = $request->input('LeadFor');
        $prefixMap = [
            'Call' => 'CA',
            'Facebook' => 'FB',
            'Whats App' => 'WA',
            'Campaign' => 'CM',
            'Website' => 'WEB',
            'LinkedIn' => 'LN',
            'Other' => 'OT',
            'Referral' => 'RF',
            'Email' => 'EM',
        ];
        $prefixFor = [
            'Hot' => 'H',
            'Cold' => 'C',
            'Warm' => 'W'
        ];
        $prefix = $prefixMap[$leadType] ?? 'XX';
        $prefixew = $prefixFor[$leadFor] ?? 'X';
        $LeadAddNew->LeadUniqueID = $prefix . $leadID . "CRM".$prefixew;
        $LeadAddNew->save();

        // $LeadContactName = $request->input('LeadContactName');
        // $LeadContactDesignation = $request->input('LeadContactDesignation');
        // $LeadContactPhone = $request->input('LeadContactPhone');
        $LeadContactName = $request->input('LeadContactName', []);
        $LeadContactDesignation = $request->input('LeadContactDesignation', []);
        $LeadContactPhone = $request->input('LeadContactPhone', []);
        $LeadContactEmail = $request->input('LeadContactEmail', []);

        foreach ($LeadContactName as $key => $title) {
            $designation = $LeadContactDesignation[$key] ?? null;
            $phone = $LeadContactPhone[$key] ?? null;
            $email = $LeadContactEmail[$key] ?? null;
            // Insert only if name + designation present AND (phone OR email present)
            if (!empty($title) && !empty($designation) && (!empty($phone) || !empty($email))) {
                DB::table('mst_leadcontacthistorydata')->insert([
                    'LeadID' => $leadID,
                    'LeadContactName' => $title,
                    'LeadContactDesignation' => $designation,
                    'LeadContactPhone' => $phone,
                    'LeadContactEmail' => $email,
                    'CreatedBy' => Session::get('FullName'),
                    'CreatedOn' => now(),
                ]);
            }
        }

        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $leadID,
            'LeadHistoryStatus' => 'Added',
            'LeadHistoryAction' => 'Lead Added By ' . Session::get('FullName'),
            'LeadHistoryMessage' => $request->input('LeadMessage'),
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // Create push notification
        $leadData = LeadModel::with('assignedUser', 'product', 'status')->find($leadID);
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>A new lead has been assigned to {$leadData->assignedUser->FullName} with the lead ID {$leadData->LeadUniqueID} from {$leadData->leadtype->LeadTypeName} for segment {$leadData->product->ProductName}.</a>";

        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => $request->input('loginID'),
            'PushNotificationFor' => 'Lead',
            'PushNotificationTitle' => 'Add A Fresh Lead',
            'PushNotificationMessage' => $PushNotificationMessage,
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]); 
        return response()->json([
        'success' => true,
            'message' => 'Lead added successfully!',
            'lead_id' => $LeadAddNew->LeadID
        ]);
        //return redirect('/manage-leads-enquiry')->with('success', 'Lead added successfully!');
    }
    public function UpdateLeadStatus(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        // Validation
        $validator = Validator::make($request->all(), [
            'leadID' => 'required|string',
            'DDTaskTYpe' => 'required',
            'LeadStatusID' => 'required|integer',
            'LeadStatusName' => 'required|string',
            'StatusLeadMessage' => 'required|string'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->with('Type', 'Status');
        }

        if ($request->input('DateRangeForApply') != "") {
            $TotalDayFollowUp = Session::get('TotalDayFollowUp');
            $date = \Carbon\Carbon::createFromFormat('Y-m-d', trim($request->input('DateRangeForApply')))->format('Y-m-d');
            
            $TotalFindDayFollowUp = LeadModel::whereDate('FollowUp', $date)
                ->where('loginID', Session::get('loginID'))
                ->count();
            //dd($TotalDayFollowUp);
            if ($TotalFindDayFollowUp <= $TotalDayFollowUp) {
            } else {
                return back()->withInput()->with('fail', 'Follow Up date limit exceeded.')->with('Type', 'Satus');
            }
        }

        // Validate Lead ID presence
        if (empty($request->input('leadID')) || $request->input('leadID') == "0") {
            return back()->withInput()->with('fail', 'Please select valid lead data.')->with('Type', 'Satus');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('leadID'))
            ->first();

        if (!$leadData) {
            return back()->withInput()->with('fail', 'Lead not found.')->with('Type', 'Satus');
        }
        $NewleadID = $leadData->LeadID;
        $LastLeadStatusID = $leadData->LeadStatusID;
        $LastLeadStatusName = $leadData->status->LeadStatusName;

        // Update the lead status
        $leadData->LeadStatusID = $request->input('LeadStatusID');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        if($LastLeadStatusID == "1"){
            $leadData->LeadResponseTime = now();
        }
        if($request->input('DateRangeForApply') != "")
        {
            $leadData->FollowUp = $request->input('DateRangeForApply');
        }
        else{
            $leadData->FollowUp = null;
        }
        $leadData->Lead_Remarks = $request->input('StatusLeadMessage');
        $leadData->save();
        if ($request->input('DateRangeForApply') != "") {
            if($LastLeadStatusName == $request->input('LeadStatusName')){
                $dateFormatted = \Carbon\Carbon::parse(time: $request->input('DateRangeForApply'))->format('D, d M Y');
                $LeadHistoryAction = Session::get('FullName') . " has changed follow up date for {$dateFormatted}.";
                $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')} for {$dateFormatted} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
            }
            else{
                $dateFormatted = \Carbon\Carbon::parse(time: $request->input('DateRangeForApply'))->format('D, d M Y');
                $LeadHistoryAction = Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')} for {$dateFormatted}.";
                $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')} for {$dateFormatted} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
            }
        } else {
            if($LastLeadStatusName == $request->input('LeadStatusName')){
                $LeadHistoryAction = Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')}.";
                $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
            }
            else{
                $LeadHistoryAction = Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')}.";
                $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the status from {$LastLeadStatusName} to {$request->input('LeadStatusName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
            }
        }
        // Save lead history
        $ColorName =  $request->input('ColorName');
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewleadID,
            'LeadHistoryStatus' => 'Lead Status Update',
            'LeadHistoryAction' => $LeadHistoryAction,
            'LeadHistoryMessage' => $request->input('StatusLeadMessage'),
            'ColorName' => $ColorName,     
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);
        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Lead Status Update',
        //     'PushNotificationMessage' => $PushNotificationMessage,       
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);      
        // if (App::environment('production')) {      
        //     $firebaseUserData = DB::table('mst_fireuser')->select('FirebaseUserID', 'loginID', 'DeviceToken')->where('loginID', '=', "1")->first();
        //     $token = $firebaseUserData->DeviceToken;
        //     $tokenuser = $leadData->assignedUser->FullName;
        //     if ($token) {
        //         $firebase = new FirebaseNotificationService();
        //         $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($PushNotificationMessage));
        //     }
        // }
        return back()->with('success', 'Lead status updated successfully!');
    }

    public function LeadShift(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        $validator = Validator::make($request->all(), [
            'NewleadID' => 'required|string',
            'NewloginID' => 'required|integer',
            'FullName' => 'required|string'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->withInput()->with('Type', 'LeadShift');
        }

        // Validate Lead ID presence
        if (empty($request->input('NewleadID')) || $request->input('NewleadID') == "0") {
            return back()->with('fail', 'Please select valid lead data.')->withInput()->with('Type', 'LeadShift');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('NewleadID'))
            ->first();

        if (!$leadData) {
            return back()->with('fail', 'Lead not found.')->withInput()->with('Type', 'LeadShift');
        }
        $leadID = $leadData->LeadID;
        $LastFullName = $leadData->assignedUser->FullName;
        $fullName = Session::get('FullName');
        $leadData->loginID = $request->input('NewloginID');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->IsShift = 1;
        $leadData->UpdatedOn = now();
        $leadData->Lead_Remarks = $fullName." reassigned this lead from {$LastFullName} to ".$request->input('FullName');
        $leadData->save();
        // Save lead history
        $LeadHistoryAction = $fullName." reassigned this lead from {$LastFullName} to ".$request->input('FullName');
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $leadID,
            'LeadHistoryStatus' => 'Lead Shift',
            'LeadHistoryAction' => $LeadHistoryAction,
            'LeadHistoryMessage' => '',
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>{$fullName} reassigned the lead from User {$LastFullName} to User {$request->input('FullName')} with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => $request->input('NewloginID'),
            'PushNotificationFor' => 'Lead',
            'PushNotificationTitle' => 'Lead Status Update',
            'PushNotificationMessage' => $PushNotificationMessage,
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);       
        // if (App::environment('production')) {       
        //     $firebaseUserData = DB::table('mst_fireuser')->select('FirebaseUserID', 'loginID', 'DeviceToken')->where('loginID', '=', "1")->first();
        //     $token = $firebaseUserData->DeviceToken;
        //     $tokenuser = $leadData->assignedUser->FullName;
        //     if ($token) {
        //         $firebase = new FirebaseNotificationService();
        //         $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($PushNotificationMessage));
        //     }
        // }
        return back()->with('success', 'Lead reassigned successfully!');
    }

    public function SaveNewLeadContact(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        // Validation
        $validator = Validator::make($request->all(), [
            'ContactleadID' => 'required|string',
            'LeadContactName' => 'required'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->with('Type', 'Contact');
        }
        

        // Validate Lead ID presence
        if (empty($request->input('ContactleadID')) || $request->input('ContactleadID') == "0") {
            return back()->withInput()->with('fail', 'Please select valid lead data.')->with('Type', 'Contact');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('ContactleadID'))
            ->first();

        if (!$leadData) {
            return back()->withInput()->with('fail', 'Lead not found.')->with('Type', 'Contact');
        }

        

        if($request->input('LeadContactPhone') != ""){
            $existingInLeads = LeadModel::where('LeadMobileNo', $request->input('LeadContactPhone'))->first();
            $existingUserContact = LeadContactHistoryModel::where('LeadContactPhone', $request->input('LeadContactPhone'))->first();

            if ($existingInLeads || $existingUserContact) {
                if ($existingInLeads) {   
                    $MsgError = $request->input('LeadContactPhone').' this mobile no. lead already exists in '.$existingInLeads->assignedUser->FullName.' panel';             
                    return back()->withInput()->with('fail', $MsgError)->with('Type', 'Contact');   
                } 
                elseif ($existingUserContact) {
                    $Lead2 = LeadModel::find($existingUserContact->LeadID);
                    $MsgError = $request->input('LeadContactPhone').' this mobile no. lead already exists in '.$Lead2->assignedUser->FullName.' panel'; 
                    return back()->withInput()->with('fail', $MsgError)->with('Type', 'Contact');   
                } 
                else {
                    return back()->withInput()->with('fail', 'Lead mobile no. already exists.')->with('Type', 'Contact');    
                }
            }
        }

        if($request->input('LeadContactEmail') != ""){
            $existingInLeads1 = LeadModel::where('LeadEmailID', $request->input('LeadContactEmail'))->first();
            $existingUserContact1 = LeadContactHistoryModel::where('LeadContactEmail', $request->input('LeadContactEmail'))->first();            
            if ($existingInLeads1) {   
                $MsgError = $request->input('LeadContactEmail'). ' this email id lead already exists in '.$existingInLeads1->assignedUser->FullName.' panel';             
                return response()->json(['success' => false, 'message' => $MsgError], 401);
            } 
            elseif ($existingUserContact1) {
                $Lead2 = LeadModel::find($existingUserContact1->LeadID);
                $MsgError = $request->input('LeadContactEmail'). ' this email id lead already exists in '.$Lead2->assignedUser->FullName.' panel'; 
                return response()->json(['success' => false, 'message' => $MsgError], 401);
            } 
            else {
                return response()->json(['success' => false, 'message' => 'Lead already exists with same details.'], 401);
            }

            if ($existingInLeads1 || $existingUserContact1) {
                return back()->withInput()->with('fail', 'Lead email id already exists.')->with('Type', 'Contact');    
            }
        }


        $LeadContactHistoryID = $request->input('LeadContactHistoryID');

        $NewleadID = $leadData->LeadID;
        // Update the lead status
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->Lead_Remarks = "Add New Contact Details";
        $leadData->save();
        if($LeadContactHistoryID == "0"){
            $LeadHistoryAction = Session::get('FullName') . " has add new contact details.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has add new contact details assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else{
            $LeadHistoryAction = Session::get('FullName') . " has update contact details.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has update details assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        if($LeadContactHistoryID == "0" || $LeadContactHistoryID == ""){
            if($request->input('LeadContactPhone') != ""){
                $exists = DB::table('mst_leadcontacthistorydata')->where('LeadContactPhone', $request->input('LeadContactPhone'))->exists();
            }
            else if($request->input('LeadContactEmail') != ""){
                $exists = DB::table('mst_leadcontacthistorydata')->where('LeadContactEmail', $request->input('LeadContactEmail'))->exists();
            }
            else{
                return back()->withInput()->with('fail', 'Please enter email or phone no.')->with('Type', 'Contact');
            }
        }
        else{
            if($request->input('LeadContactPhone') != ""){
                $exists = DB::table('mst_leadcontacthistorydata')
                    ->where('LeadContactHistoryID', '!=', (int) $request->input('LeadContactHistoryID'))
                    ->where('LeadContactPhone', $request->input('LeadContactPhone'))
                    ->exists();
            }
            else if($request->input('LeadContactEmail') != ""){
                    $exists = DB::table('mst_leadcontacthistorydata')
                    ->where('LeadContactHistoryID', '!=', (int) $request->input('LeadContactHistoryID'))
                    ->where('LeadContactEmail', $request->input('LeadContactEmail'))
                    ->exists();
            }
            else{
                return back()->withInput()->with('fail', 'Please enter email or phone no.')->with('Type', 'Contact');
            }
        }
        if (!$exists) {
            if($LeadContactHistoryID == "0" || $LeadContactHistoryID == ""){
                // Save lead history
                DB::table('mst_leadhistorydata')->insert([
                    'LeadID' => $NewleadID,
                    'LeadHistoryStatus' => 'Contact Details',
                    'LeadHistoryAction' => 'Add New Contact Details',
                    'LeadHistoryMessage' => $LeadHistoryAction,
                    'CreatedBy' => Session::get('FullName'),
                    'CreatedOn' => now()
                ]);

                // Save lead history
                DB::table('mst_leadcontacthistorydata')->insert([
                    'LeadID' => $NewleadID,
                    'LeadContactName' => $request->input('LeadContactName'),
                    'LeadContactDesignation' => $request->input('LeadContactDesignation'),
                    'LeadContactPhone' => $request->input('LeadContactPhone'),
                    'LeadContactEmail' => $request->input('LeadContactEmail'),
                    'CreatedBy' => Session::get('FullName'),
                    'CreatedOn' => now()
                ]);
                

                // DB::table('mst_pushnotificationdata')->insert([
                //     'loginID' => Session::get('loginID'),
                //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
                //     'PushNotificationFor' => 'Lead',
                //     'PushNotificationTitle' => 'Add New Contact Details',
                //     'PushNotificationMessage' => $PushNotificationMessage,
                //     'IsRead' => 0,
                //     'PostedDate' => now(),
                //     'UpdatedBy' => Session::get('FullName'),
                //     'UpdatedOn' => now()
                // ]);
                return back()->with('success', 'Contact added successfully!')->with('Type', 'Contact');
            } 
            else{
                // Save lead history
                DB::table('mst_leadhistorydata')->insert([
                    'LeadID' => $NewleadID,
                    'LeadHistoryStatus' => 'Contact Details',
                    'LeadHistoryAction' => 'Update Contact Details',
                    'LeadHistoryMessage' => $LeadHistoryAction,
                    'CreatedBy' => Session::get('FullName'),
                    'CreatedOn' => now()
                ]);

                // Save lead history
                DB::table('mst_leadcontacthistorydata')
                    ->where('LeadContactHistoryID', $request->input('LeadContactHistoryID'))
                    ->update([
                        'LeadContactName' => $request->input('LeadContactName'),
                        'LeadContactDesignation' => $request->input('LeadContactDesignation'),
                        'LeadContactPhone' => $request->input('LeadContactPhone'),
                        'LeadContactEmail' => $request->input('LeadContactEmail'),
                        'CreatedBy' => Session::get('FullName'),
                        'CreatedOn' => now()
                    ]);
                


                // DB::table('mst_pushnotificationdata')->insert([
                //     'loginID' => Session::get('loginID'),
                //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
                //     'PushNotificationFor' => 'Lead',
                //     'PushNotificationTitle' => 'Update Contact Details',
                //     'PushNotificationMessage' => $PushNotificationMessage,
                //     'IsRead' => 0,
                //     'PostedDate' => now(),
                //     'UpdatedBy' => Session::get('FullName'),
                //     'UpdatedOn' => now()
                // ]);
                return back()->with('success', 'Contact updated successfully!')->with('Type', 'Contact');
            }
        } else{
            return back()->withInput()->with('fail', 'Phone No. alreday exists')->with('Type', 'Contact');           
        }
    }
    public function UpdateLeadFor(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $validator = Validator::make($request->all(), [
            'ForleadID' => 'required|string',
            'ForLeadFor' => 'required'
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->withInput()->with('Type', 'LeadType');
        }
        // Validate Lead ID presence
        if (empty($request->input('ForleadID')) || $request->input('ForleadID') == "0") {
            return back()->with('fail', 'Please select valid lead data.')->withInput()->with('Type', 'LeadType');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('ForleadID'))
            ->first();

        if (!$leadData) {
            return back()->with('fail', 'Lead not found.')->withInput()->with('Type', 'LeadType');
        }
        $NewleadID = $leadData->LeadID;
        $LastLeadFor = $leadData->LeadFor;

        // Update the lead status
        $leadData->LeadFor = $request->input('ForLeadFor');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->Lead_Remarks = Session::get('FullName') . " has changed the type from {$LastLeadFor} to {$request->input('ForLeadFor')}.";
        $leadData->save();
        $LeadHistoryAction = Session::get('FullName') . " has changed the type from {$LastLeadFor} to {$request->input('ForLeadFor')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.";
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the type from {$LastLeadFor} to {$request->input('ForLeadFor')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewleadID,
            'LeadHistoryStatus' => 'Lead Update',
            'LeadHistoryAction' => 'Lead Type Update',
            'LeadHistoryMessage' => Session::get('FullName') . " has changed the type from {$LastLeadFor} to {$request->input('ForLeadFor')}.",
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Lead Type Update',
        //     'PushNotificationMessage' => $PushNotificationMessage,
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);
        return back()->with('success', 'Lead type updated successfully!');
    }

    public function UpdateLeadCategory(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $validator = Validator::make($request->all(), [
            'CategoryleadID' => 'required|string',
            'NewLeadCategoryID' => 'required',
            'LeadCategoryName' => 'required'
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->withInput()->with('Type', 'LeadCategory');
        }
        // Validate Lead ID presence
        if (empty($request->input('CategoryleadID')) || $request->input('ForleaCategoryleadIDdID') == "0") {
            return back()->with('fail', 'Please select valid lead data.')->withInput()->with('Type', 'LeadCategory');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('CategoryleadID'))
            ->first();

        if (!$leadData) {
            return back()->with('fail', 'Lead not found.')->withInput()->with('Type', 'LeadCategory');
        }
        $NewleadID = $leadData->LeadID;
        $LastLeadCategoryName = $leadData->category->LeadCategoryName;

        // Update the lead status
        $leadData->LeadCategoryID = $request->input('NewLeadCategoryID');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->Lead_Remarks = Session::get('FullName') . " has changed the category from {$LastLeadCategoryName} to {$request->input('LeadCategoryName')}.";
        $leadData->save();
        $LeadHistoryAction = Session::get('FullName') . " has changed the category from {$LastLeadCategoryName} to {$request->input('LeadCategoryName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.";
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the category from {$LastLeadCategoryName} to {$request->input('LeadCategoryName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewleadID,
            'LeadHistoryStatus' => 'Lead Update',
            'LeadHistoryAction' => 'Lead Category Update',
            'LeadHistoryMessage' => Session::get('FullName') . " has changed the category from {$LastLeadCategoryName} to {$request->input('LeadCategoryName')}",
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Lead Category Update',
        //     'PushNotificationMessage' => $PushNotificationMessage,
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);
        return back()->with('success', 'Lead Category updated successfully!');
    }

    public function ImportFromExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $file = $request->file('excel_file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $insertedCount = 0;

        // Skip header row
        foreach (array_slice($rows, 1) as $row) {
            // Adjust columns based on your Excel structure
            $fullName = trim($row[0] ?? '');
            $email    = trim($row[1] ?? '');
            $mobile   = trim($row[2] ?? '');
            $company  = trim($row[3] ?? '');
            
            // Skip if any required field is empty
            if (!$fullName || !$email || !$mobile || !$company) {
                continue;
            }

            // Skip if mobile already exists in Lead or LeadContactHistory
            $isDuplicate = LeadModel::where('LeadMobileNo', $mobile)->exists() ||
                        LeadContactHistoryModel::where('LeadContactPhone', $mobile)->exists();

            if ($isDuplicate) {
                continue;
            }
            
            //dd($product);
            // Product name
            $product = ProductModel::find($request->ExcelProductID);
            $ProductName = $product ? $product->ProductName : '';

            // Insert new lead
            $LeadAddNew = new LeadModel();
            $LeadAddNew->loginID = $request->ExcelloginID;
            $LeadAddNew->LeadStatusID = 1;
            $LeadAddNew->ProductID = $request->ExcelProductID;
            $LeadAddNew->LeadCategoryID = $request->ExcelLeadCategoryID;
            $LeadAddNew->ProductName = $ProductName;
            $LeadAddNew->LeadType = $request->ExcelLeadType;
            $LeadAddNew->LeadFor = $request->ExcelLeadFor;
            $LeadAddNew->LeadCompanyName = $company;
            $LeadAddNew->LeadFullName = $fullName;
            $LeadAddNew->LeadEmailID = $email;
            $LeadAddNew->LeadMobileNo = $mobile;
            $LeadAddNew->LeadMessage = '';
            $LeadAddNew->Lead_Remarks = '';
            $LeadAddNew->CreatedBy = Session::get('FullName');
            $LeadAddNew->CreatedOn = now();
            $LeadAddNew->PostedDate = now();
            $LeadAddNew->IsShift = 0;
            $LeadAddNew->save();

            // Generate LeadUniqueID
            $leadID = $LeadAddNew->LeadID;
            $prefixMap = [
                'Call' => 'CA', 'Facebook' => 'FB', 'Whats App' => 'WA', 'Campaign' => 'CM',
                'Website' => 'WEB', 'LinkedIn' => 'LN', 'Other' => 'OT', 'Referral' => 'RF', 'Email' => 'EM',
            ];
            $prefixFor = ['Hot' => 'H', 'Cold' => 'C', 'Warm' => 'W'];
            $prefix = $prefixMap[$request->ExcelLeadType] ?? 'XX';
            $prefixew = $prefixFor[$request->ExcelLeadFor] ?? 'X';

            $LeadAddNew->LeadUniqueID = $prefix . $leadID . "CRM" . $prefixew;
            $LeadAddNew->save();

            // Lead history
            DB::table('mst_leadhistorydata')->insert([
                'LeadID' => $leadID,
                'LeadHistoryStatus' => 'Added',
                'LeadHistoryAction' => 'Lead Added By ' . Session::get('FullName'),
                'LeadHistoryMessage' => '',
                'CreatedBy' => Session::get('FullName'),
                'CreatedOn' => now()
            ]);

            // Push Notification
            $leadData = LeadModel::with('assignedUser', 'product', 'status')->find($leadID);
            if ($leadData) {
                $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>A new lead has been assigned to {$leadData->assignedUser->FullName} with the lead ID {$leadData->LeadUniqueID} from {$leadData->LeadType} for segment {$leadData->product->ProductName}.</a>";

                // DB::table('mst_pushnotificationdata')->insert([
                //     'loginID' => Session::get('loginID'),
                //     'loginIDTo' => $request->ExcelloginID,
                //     'PushNotificationFor' => 'Lead',
                //     'PushNotificationTitle' => 'Add A Fresh Lead',
                //     'PushNotificationMessage' => $PushNotificationMessage,
                //     'IsRead' => 0,
                //     'PostedDate' => now(),
                //     'UpdatedBy' => Session::get('FullName'),
                //     'UpdatedOn' => now()
                // ]);                      
                // if (App::environment('production')) {       
                //     $firebaseUserData = DB::table('mst_fireuser')->select('FirebaseUserID', 'loginID', 'DeviceToken')->where('loginID', '=', $leadData->loginID)->first();
                //     $token = $firebaseUserData->DeviceToken;
                //     $tokenuser = $leadData->assignedUser->FullName;
                //     if ($token) {
                //         $firebase = new FirebaseNotificationService();
                //         $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($PushNotificationMessage));
                //     }
                // }
            }
            $insertedCount++;
        }
        
        //dd($rows);
        return back()->with('success', 'Leads imported successfully! Total new rows: ' . $insertedCount);
    }

    public function UpdateCodedata()
    {
        
        $leadData = LeadModel::get();

        foreach ($leadData as $lead) {
            $leadID = $lead->LeadID;
            // $leadType = $lead->LeadType;
            // $leadFor = $lead->LeadFor;

            // $prefixMap = [
            //     'Call'      => 'CA',
            //     'Facebook'  => 'FB',
            //     'Whats App' => 'WA',
            //     'Campaign'  => 'CM',
            //     'Website'   => 'WEB',
            //     'LinkedIn'  => 'LN',
            //     'Other'     => 'OT',
            //     'Referral'  => 'RF',
            //     'Email'     => 'EM',
            // ];

            // $prefixFor = [
            //     'Hot'  => 'H',
            //     'Cold' => 'C',
            //     'Warm' => 'W',
            // ];

            // $prefix = $prefixMap[$leadType] ?? 'XX';
            // $prefixew = $prefixFor[$leadFor] ?? 'X';

            // $lead->LeadUniqueID = $prefix . $leadID . "CRM" . $prefixew;
            // $lead->save();
            
            if($lead->address != ""){
                LeadOtherParameterModel::create([
                    'LeadID' => $leadID,
                    'LeadOtherParameterTitle' => "Address",
                    'LeadOtherParameterValue' => $lead->address,
                    'UpdatedBy' => $lead->executive,
                    'UpdatedOn' => $lead->UpdatedOn
                ]);
            }
            if($lead->state != ""){
                LeadOtherParameterModel::create([
                    'LeadID' => $leadID,
                    'LeadOtherParameterTitle' => "State",
                    'LeadOtherParameterValue' => $lead->state,
                    'UpdatedBy' => $lead->executive,
                    'UpdatedOn' => $lead->UpdatedOn
                ]);
            }
            if($lead->mobile2 != ""){
                $rawValue = $lead->mobile2 ?? '';
                if (strpos($rawValue, '-') !== false) {
                    [$mobile, $name] = explode('-', $rawValue, 2);
                    $mobile = trim($mobile);
                    $name = trim($name);

                    if($mobile != ""){
                        DB::table('mst_leadcontacthistorydata')->insert([
                            'LeadID' => $leadID,
                            'LeadContactName' => $name,
                            'LeadContactDesignation' => '',
                            'LeadContactPhone' => $mobile,
                            'CreatedBy' => Session::get('FullName'),
                            'CreatedOn' => now()
                        ]);
                    }
                }

            }
            DB::table('mst_leadhistorydata')->insert([
                'LeadID' => $leadID,
                'LeadHistoryStatus' => 'Lead Status',
                'LeadHistoryAction' => '',
                'LeadHistoryMessage' => $lead->Description,
                'CreatedBy' => $lead->executive,
                'CreatedOn' => $lead->UpdatedOn
            ]);

        }

        return back()->with('success', 'Lead unique codes updated successfully.');
    }

    public function ExportToExcel(Request $request)
    {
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
        //dd($adminIDs);
        $search = $request['search'] ?? "";
        $Status = $request['Status'] ?? "";
        $Product = $request['Product'] ?? "";
        $User = $request['User'] ?? "";
        $Source = $request['Source'] ?? "";
        $Type = $request['Type'] ?? "";
        $startDate = $request['Start'] ?? "";
        $endDate = $request['End'] ?? "";
        $startDate = $request['Start'] ?? "";
        $endDate = $request['End'] ?? "";         
        $TodayFilter = $request['Today'] ?? "";                  
        $Convert = $request['Convert'] ?? "";       
        $AllFilter = $request['All'] ?? "";
        $Transferred = $request['Transferred'] ?? "";
        if($TodayFilter == "Yes" && $startDate == "" && $endDate == ""){
            $today = Carbon::today();
            $startDate = $request['Start'] ?? $today->toDateString();
            $endDate = $request['End'] ?? $today->toDateString();
        }
        $PageSize = $request['PageSize'] ?? "25";
        $search = $request['search'] ?? "";
        $Status = $request->input('Status', []);
        $Product = $request->input('Segment', []);
        $User = $request->input('User', []);
        $Source = $request->input('Source', []);
        $Type = $request->input('Type', []);
        $State = $request->input('State', []);
        $Category = $request->input('Category', []);
        //dd($Source );
        if (!empty($User)) {
            $query = LeadModel::query()->whereIn('loginID', $User);
        }
        else{
            $query = LeadModel::query()->whereIn('loginID', $adminIDs);
        }
        if (!empty($Status)) {
            $query->whereIn('LeadStatusID', $Status);
        }
        if (!empty($Product)) {
            $query->whereIn('ProductID', $Product);
        }
        if (!empty($Source)) {
            $query->whereIn('LeadTypeID', $Source);
        }
        if (!empty($Type)) {
            $query->whereIn('LeadFor', $Type);
        }
        if (!empty($State)) {
            $query->whereIn('StateName', $State);
        }
        if (!empty($Category)) {
            $query->whereIn('LeadCategoryID', $Category);
        }
        if ($Transferred != "" && $Transferred == "Yes") {
            $query = LeadModel::query()->where('IsShift', "=", 1);
        }
        if (!empty($startDate) && !empty($endDate)) {
            if($AllFilter == "Yes"){
                $query->whereDate('PostedDate', Carbon::parse($startDate));
            }
            else if($Convert == "Yes"){
                $query->whereDate('UpdatedOn', Carbon::parse($startDate));
            }
            else{
                if ($startDate === $endDate) {
                // If both are same day, use whereDate
                    $query->whereDate('FollowUp', Carbon::parse($startDate));
                } else {
                    // For date ranges
                    $query->whereBetween('FollowUp', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
            }                
        }
        else{
            if($TodayFilter == "Overdue"){
                $today = Carbon::today();
                $query->whereDate('FollowUp', '<', $today);
            }
        }
        if ($search != "") {
            $query->where(function ($q) use ($search) {
                $q->where('LeadFullName', 'LIKE', "%$search%")
                ->orWhere('LeadMobileNo', 'LIKE', "%$search%")
                ->orWhere('LeadEmailID', 'LIKE', "%$search%")
                ->orWhere('LeadUniqueID', 'LIKE', "%$search%")
                ->orWhere('LeadCompanyName', 'LIKE', "%$search%")
                ->orWhereHas('contacthistorydata', function ($subQuery) use ($search) {
                    $subQuery->where('LeadContactName', 'LIKE', "%$search%")
                            ->orWhere('LeadContactPhone', 'LIKE', "%$search%");
                });
            });
        }
        if($TodayFilter == "Overdue"){
            $LeadData = $query->where("LeadID", ">", 0)
            ->orderBy('FollowUp', 'asc')->get();
        }
        else{
        $LeadData = $query->where("LeadID", ">", 0)
            ->orderBy('LeadID', 'desc')->get();
        }
        $LeadData = $query->where("LeadID", ">", 0)->orderBy('LeadID', 'Asc')->get();
        // Spreadsheet start
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        // Set Excel column headers (1st row)
        $sheet->setCellValue('A1', 'S. No.');
        $sheet->setCellValue('B1', 'LeadID');
        $sheet->setCellValue('C1', 'Company');
        $sheet->setCellValue('D1', 'Name');
        $sheet->setCellValue('E1', 'Phone');
        $sheet->setCellValue('F1', 'Email');
        $sheet->setCellValue('G1', 'Product');
        $sheet->setCellValue('H1', 'Source');
        $sheet->setCellValue('I1', 'Status');
        $sheet->setCellValue('J1', 'Follow Up');
        $sheet->setCellValue('K1', 'Type');
        $sheet->setCellValue('L1', 'Category');
        $sheet->setCellValue('M1', 'Lead Assigned');
        $sheet->setCellValue('N1', 'Old Executive');
        $sheet->setCellValue('O1', 'Feedback');
        $sheet->setCellValue('P1', 'Updated');

        // Fill data starting from row 2
        $row = 2;
        $serial = 1;

        foreach ($LeadData as $lead) {
            $sheet->setCellValue('A' . $row, $serial++);
            $sheet->setCellValue('B' . $row, $lead->LeadUniqueID);
            $sheet->setCellValue('C' . $row, $lead->LeadCompanyName);
            $sheet->setCellValue('D' . $row, $lead->LeadFullName);
            $sheet->setCellValue('E' . $row, $lead->LeadMobileNo);
            $sheet->setCellValue('F' . $row, $lead->LeadEmailID);
            $sheet->setCellValue('G' . $row, optional($lead->product)->ProductName);
            $sheet->setCellValue('H' . $row, optional($lead->leadtype)->LeadTypeName);
            $sheet->setCellValue('I' . $row, optional($lead->status)->LeadStatusName);
            $sheet->setCellValue('J' . $row, $lead->FollowUp);
            $sheet->setCellValue('K' . $row, $lead->LeadFor);
            $sheet->setCellValue('L' . $row, optional($lead->category)->LeadCategoryName);
            $sheet->setCellValue('M' . $row, optional($lead->assignedUser)->FullName);
            $sheet->setCellValue('N' . $row, $lead->executive ?? '');
            $sheet->setCellValue('O' . $row, $lead->Lead_Remarks);
            $sheet->setCellValue('P' . $row, $lead->UpdatedOn);
            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'leads-export.xlsx';
        $response = response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment;filename="' . $filename . '"',
                'Cache-Control' => 'max-age=0',
            ]
        );
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?" . request()->getQueryString() . "'>" . Session::get('FullName') . " has Export to Excel.</a>";
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
            'PushNotificationFor' => 'Lead',
            'PushNotificationTitle' => 'Export to Excel',
            'PushNotificationMessage' => $PushNotificationMessage,
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);

        return $response;
    }

    public function BulkLeadUpdateData(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $validator = Validator::make($request->all(), [
            'BulkLeadShift' => 'required|string',
            'BulkLeadShiftMSg' => 'required|string',
            'BulkLeadUserID' => 'required|string'
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->withInput()->with('Type', 'BulkLeadUpdate');
        }
        $leadIDs = explode(',', $request->input('BulkLeadShift'));
        $shiftMsgs = explode(',', $request->input('BulkLeadShiftMSg'));
        $userID = $request->input('BulkLeadUserID');
        $userName = $request->input('BulkLeadUserName');

        if (empty($leadIDs) || empty($userID)) {
            return back()->with('fail', 'Invalid lead selection or user.')->withInput()->with('Type', 'BulkLeadUpdate');
        }
        //dd($leadIDs);
        LeadModel::whereIn('LeadID', $leadIDs)->update([
            'loginID' => $request->input('BulkLeadUserID'),
            'IsShift' => 1,
            'UpdatedOn' => now(),
            'Lead_Remarks' => "The admin reassigned this lead to ".$userName,
            'UpdatedBy' => $userName
        ]);
        $PushNotificationMessage = $LeadHistoryAction = "The admin reassigned the leads from " . $request->input('BulkLeadShiftMSg') . " to user " . $request->input('BulkLeadUserName') . ".";
        foreach ($leadIDs as $index => $leadID) {
            $leadID = trim($leadID);

            // Skip if empty or not numeric
            if (empty($leadID) || !is_numeric($leadID)) {
                continue;
            }

            $fromMessage = $shiftMsgs[$index] ?? 'Unknown Source';
            $LeadHistoryAction = "The admin reassigned the lead from ($fromMessage) to user $userName.";

            DB::table('mst_leadhistorydata')->insert([
                'LeadID' => (int) $leadID,
                'LeadHistoryStatus' => 'Lead Shift',
                'LeadHistoryAction' => $LeadHistoryAction,
                'LeadHistoryMessage' => '',
                'CreatedBy' => Session::get('FullName'),
                'CreatedOn' => now()
            ]);
        }

        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => $request->input('BulkLeadUserID'),
            'PushNotificationFor' => 'Lead',
            'PushNotificationTitle' => 'Lead Shift',
            'PushNotificationMessage' => $PushNotificationMessage,
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);       
        // if (App::environment('production')) {       
        //     $firebaseUserData = DB::table('mst_fireuser')->select('FirebaseUserID', 'loginID', 'DeviceToken')->where('loginID', '=', "1")->first();
        //     $token = $firebaseUserData->DeviceToken;
        //     $tokenuser = $leadData->assignedUser->FullName;
        //     if ($token) {
        //         $firebase = new FirebaseNotificationService();
        //         $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($PushNotificationMessage));
        //     }
        // }
        return back()->with('success', 'Lead reassigned successfully!');
    }

    public function BulkLeadDeleteData(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        // Validation
        $request->validate([
            'BulkLeadDelete' => 'required',
            'BulkLeadDeleteMSg' => 'required'
        ]);

        $leadIDs = array_filter(explode(',', $request->input('BulkLeadDelete')));

        if (empty($leadIDs)) {
            return back()->with('fail', 'No leads selected for deletion.');
        }

        // Delete the leads
        LeadModel::whereIn('LeadID', $leadIDs)->delete();
        LeadHistoryModel::whereIn('LeadID', $leadIDs)->delete();
        LeadContactHistoryModel::whereIn('LeadID', $leadIDs)->delete();
        LeadOtherParameterModel::whereIn('LeadID', $leadIDs)->delete();
        LeadOtherParameterModel::whereIn('LeadID', $leadIDs)->delete();
        $PushNotificationMessage = "The admin deleted " . $request->input('BulkLeadDeleteMSg');
        // Optional: Insert push notification if needed
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => Session::get('ParentUserID'),
            'PushNotificationFor' => 'Lead Delete',
            'PushNotificationTitle' => 'Bulk Lead Deletion',
            'PushNotificationMessage' => $PushNotificationMessage,
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);

        return back()->with('success', 'Selected leads deleted successfully!');
    }

    public function UpdateLeadDeatils(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        // Validation
        $request->validate([
            'UpdateleadID' => 'required'
        ]);

        // Validate Lead ID presence
        if (empty($request->input('UpdateleadID')) || $request->input('UpdateleadID') == "0") {
            return back()->with('fail', 'Please select valid lead data.');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')->where("LeadID", $request->input('UpdateleadID'))->first();

        if (!$leadData) {
            return back()->with('fail', 'Lead not found.');
        }
        $NewleadID = $leadData->LeadID;
        //$leadData->UpdateLeadFullName = $request->input('UpdateLeadCompanyName');
        $leadData->LeadFullName = $request->input('UpdateLeadFullName');
        $leadData->LeadEmailID = $request->input('UpdateLeadEmailID');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->save();
        $PushNotificationMessage = $LeadHistoryAction = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has updated lead profile with lead ID {$leadData->LeadUniqueID}.</a>";
        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewleadID,
            'LeadHistoryStatus' => 'Lead Profile Update',
            'LeadHistoryAction' => $LeadHistoryAction,
            'LeadHistoryMessage' => $request->input('StatusLeadMessage'),
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Lead Profile Update',
        //     'PushNotificationMessage' => $PushNotificationMessage,
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);      
        // if (App::environment('production')) {      
        //     $firebaseUserData = DB::table('mst_fireuser')->select('FirebaseUserID', 'loginID', 'DeviceToken')->where('loginID', '=', "1")->first();
        //     $token = $firebaseUserData->DeviceToken;
        //     $tokenuser = $leadData->assignedUser->FullName;
        //     if ($token) {
        //         $firebase = new FirebaseNotificationService();
        //         $firebase->sendToDevice($token, "Hi {$tokenuser}", strip_tags($PushNotificationMessage));
        //     }
        // }
        return back()->with('success', 'Lead status updated successfully!');
    }

    /*public function ActivityLogs(Request $request)
    {
        if (Session::has('loginID')) {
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
            
            $startDate = $request['Start'] ?? "";
            $endDate = $request['End'] ?? "";         
            $TodayFilter = $request['Today'] ?? "";
            if($TodayFilter == "Yes" && $startDate == "" && $endDate == ""){
                $today = Carbon::today();
                $startDate = $request['Start'] ?? $today->toDateString();
                $endDate = $request['End'] ?? $today->toDateString();
            }
            $PageSize = $request['PageSize'] ?? "25";
            $search = $request['search'] ?? "";
            $Status = $request['Status'] ?? "";
            $Product = $request['Product'] ?? "";
            $User = $request['User'] ?? "";
            $Source = $request['Source'] ?? "";
            $Type = $request['Type'] ?? "";
            $SearchBy = $request['SearchBy'] ?? "";
            // Get only users involved in leads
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

            // Get only lead statuses used in leads by those users
            $LeadStatusData = LeadStatusModel::whereIn('LeadStatusID', function($query) use ($adminIDs) {
                    $query->select('LeadStatusID')
                        ->from('mst_leaddata')
                        ->whereNotNull('LeadStatusID')
                        ->whereIn('loginID', $adminIDs);
                })
                ->orderBy('LeadStatusName', 'asc')
                ->get();

            // Get only products/projects used in leads
            $ProductData = ProductModel::whereIn('ProductID', function($query) use ($adminIDs) {
                    $query->select('ProductID')
                        ->distinct()
                        ->from('mst_leaddata')
                        ->whereNotNull('ProductID')
                        ->whereIn('loginID', $adminIDs);
                })
                ->orderBy('ProductName', 'asc')
                ->get();

            $SourceData = LeadTypeModel::orderBy('LeadTypeName', 'asc')->get();
            $TypeData = LeadModel::select('LeadFor')->distinct()->orderBy('LeadFor', 'asc')->get();
            // Fetch leads filtered by loginID and search
            
            if ($User != "") {
                $query = LeadModel::query()->where('loginID', "=", $User);
            }
            else{
                $query = LeadModel::query()->whereIn('loginID', $adminIDs);
            }
            if ($Status != "") {
                $query->where('LeadStatusID', "=", $Status);
            }
            if ($Product != "") {
                $query->where('ProductID', "=", $Product);
            }
            if ($Source != "") {
                $query->where('LeadTypeID', "=", $Source);
            }
            if ($Type != "") {
                $query->where('LeadFor', "=", $Type);
            }
            if ($startDate != "" && $endDate != "") {
                if($SearchBy == "Create_By"){
                    $query->whereBetween('CreatedOn', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }else{
                    $query->whereBetween('UpdatedOn', [
                        Carbon::parse($startDate)->startOfDay(),
                        Carbon::parse($endDate)->endOfDay()
                    ]);
                }
            }
            if ($search != "") {
                $query->where(function ($q) use ($search) {
                    $q->where('LeadFullName', 'LIKE', "%$search%")
                    ->orWhere('LeadMobileNo', 'LIKE', "%$search%")
                    ->orWhere('LeadEmailID', 'LIKE', "%$search%")
                    ->orWhere('LeadUniqueID', 'LIKE', "%$search%")
                    ->orWhereHas('contacthistorydata', function ($subQuery) use ($search) {
                        $subQuery->where('LeadContactName', 'LIKE', "%$search%")
                                ->orWhere('LeadContactPhone', 'LIKE', "%$search%");
                    });
                });
            }
            if($SearchBy == "Create_By"){
                $LeadData = $query->where("LeadID", ">", 0)
                    ->orderBy('CreatedOn', 'asc')
                    ->paginate($PageSize);
            }
            else{
                $LeadData = $query->where("LeadID", ">", 0)
                    ->orderBy('UpdatedOn', 'desc')
                    ->paginate($PageSize);
            }

                        // Final view response
            return view('MyActivityLogs', [
                'LeadData' => $LeadData,
                'UserData' => $UserData,
                'LeadStatusData' => $LeadStatusData,
                'ProductData' => $ProductData,
                'SourceData' => $SourceData,
                'TypeData' => $TypeData
            ]);
        }
        else{
            return redirect('/login');
        }
    }*/

    public function ActivityLogs(Request $request)
    {
        if (Session::has('loginID')) {            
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
            //dd($adminIDs);

            
            $startDate = $request['Start'] ?? "";
            $endDate = $request['End'] ?? "";         
            $TodayFilter = $request['Today'] ?? "";                  
            $Convert = $request['Convert'] ?? "";       
            $AllFilter = $request['All'] ?? "";
            $Transferred = $request['Transferred'] ?? "";
            if($TodayFilter == "Yes" && $startDate == "" && $endDate == ""){
                $today = Carbon::today();
                $startDate = $request['Start'] ?? $today->toDateString();
                $endDate = $request['End'] ?? $today->toDateString();
            }
            $PageSize = $request['PageSize'] ?? "30";
            $search = $request['search'] ?? "";
            $Status = $request->input('Status', []);
            $Product = $request->input('Segment', []);
            $User = $request->input('User', []);
            $Source = $request->input('Source', []);
            $Type = $request->input('Type', []);
            $State = $request->input('State', []);
            $Category = $request->input('Category', []);
            $SearchBy = $request['SearchBy'] ?? "";
            //dd($Source );
            if (!empty($User)) {
                $query = LeadModel::query()->whereIn('loginID', $User);
            }
            else{
                $query = LeadModel::query()->whereIn('loginID', $adminIDs);
            }
            if (!empty($Status)) {
                $query->whereIn('LeadStatusID', $Status);
            }
            if (!empty($Product)) {
                $query->whereIn('ProductID', $Product);
            }
            if (!empty($Source)) {
                $query->whereIn('LeadTypeID', $Source);
            }
            if (!empty($Type)) {
                $query->whereIn('LeadFor', $Type);
            }
            if (!empty($State)) {
                $query->whereIn('StateName', $State);
            }
            if (!empty($Category)) {
                $query->whereIn('LeadCategoryID', $Category);
            }
            if ($Transferred != "" && $Transferred == "Yes") {
                $query->where('IsShift', "=", 1);
            }
            if (!empty($startDate) && !empty($endDate)) {
                if($AllFilter == "Yes"){
                    $query->whereDate('PostedDate', Carbon::parse($startDate));
                }
                else if($Convert == "Yes"){
                    $query->whereDate('UpdatedOn', Carbon::parse($startDate));
                }
                else{
                    if($SearchBy == "Create_By"){
                        if ($startDate === $endDate) {
                        // If both are same day, use whereDate
                            $query->whereDate('CreatedOn', Carbon::parse($startDate));
                        } else {
                            // For date ranges
                            $query->whereBetween('CreatedOn', [
                                Carbon::parse($startDate)->startOfDay(),
                                Carbon::parse($endDate)->endOfDay()
                            ]);
                        }
                    }
                    else{                        
                        if ($startDate === $endDate) {
                        // If both are same day, use whereDate
                            $query->whereDate('UpdatedOn', Carbon::parse($startDate));
                        } else {
                            // For date ranges
                            $query->whereBetween('UpdatedOn', [
                                Carbon::parse($startDate)->startOfDay(),
                                Carbon::parse($endDate)->endOfDay()
                            ]);
                        }
                    }
                }                
            }
            else{
                if($TodayFilter == "Overdue"){
                    $today = Carbon::today();
                    $query->whereDate('FollowUp', '<', $today);
                }
            }
            if ($search != "") {
                $query->where(function ($q) use ($search) {
                    $q->where('LeadFullName', 'LIKE', "%$search%")
                    ->orWhere('LeadMobileNo', 'LIKE', "%$search%")
                    ->orWhere('LeadEmailID', 'LIKE', "%$search%")
                    ->orWhere('LeadUniqueID', 'LIKE', "%$search%")
                    ->orWhere('LeadCompanyName', 'LIKE', "%$search%")
                    ->orWhereHas('contacthistorydata', function ($subQuery) use ($search) {
                        $subQuery->where('LeadContactName', 'LIKE', "%$search%")
                                ->orWhere('LeadContactPhone', 'LIKE', "%$search%");
                    });
                });
            }
            if($TodayFilter == "Overdue"){
                $LeadData = $query->where("LeadID", ">", 0)
                ->orderBy('FollowUp', 'asc')
                ->paginate($PageSize);
            }
            else{
                $LeadData = $query->where("LeadID", ">", 0)
                ->orderBy('LeadID', 'desc')
                ->paginate($PageSize);
            }

            // Dropdowns for shifting, assigning, etc.
            $UserForAdd = AdminLoginModel::where("RoleID", ">", 2)
                ->where("IsLead", "=", 1)
                ->where("ActiveStatus", "=", 1)
                ->whereIn('loginID', $adminIDs)
                ->orderBy('FullName', 'asc')
                ->get();

            $ProductForAdd = ProductModel::where("ProductID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('ProductName', 'asc')
                ->get();

            $LeadStatusAdd = LeadStatusModel::where("LeadStatusID", ">", 1)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('LeadStatusName', 'asc')
                ->get();

            $LeadCategoryAdd = LeadCategoryModel::where("ActiveStatus", "=", 1)
                ->orderBy('LeadCategoryName', 'asc')
                ->get();
            $LeadTypeModelAdd = LeadTypeModel::where("LeadTypeID", ">", 0)
                ->where("ActiveStatus", "=", 1)
                ->orderBy('LeadTypeName', 'asc')
                ->get();

            // Dropdowns for shifting, assigning, etc.
            $UserData = AdminLoginModel::where("RoleID", ">", 1)->where("IsLead", "=", 1)->whereIn('loginID', $adminIDs)->orderBy('FullName', 'asc')->get();
            $ProductData = ProductModel::orderBy('ProductName', 'asc')->get();
            $LeadStatusData = LeadStatusModel::orderBy('LeadStatusName', 'asc')->get();
            $LeadCategoryData = LeadCategoryModel::orderBy('LeadCategoryName', 'asc')->get();
            $LeadTypeModelData = LeadTypeModel::orderBy('LeadTypeName', 'asc')->get();

            // Final view response
            return view('MyActivityLogs', [
                'LeadData' => $LeadData,
                'UserData' => $UserData,
                'ProductData' => $ProductData,
                'LeadStatusData' => $LeadStatusData,
                'LeadCategoryData' => $LeadCategoryData,
                'LeadTypeModelData' => $LeadTypeModelData,
                'UserForAdd' => $UserForAdd,
                'ProductForAdd' => $ProductForAdd,
                'LeadStatusAdd' => $LeadStatusAdd,
                'LeadCategoryAdd' => $LeadCategoryAdd,
                'LeadTypeModelAdd' => $LeadTypeModelAdd
            ]);
        }
        else{
            return redirect('/login');
        }
    }

    public function SearchLeadData($search)
    {
        $query = LeadModel::query();
        $query->where(function ($q) use ($search) {
                    $q->where('LeadFullName', 'LIKE', "%$search%")
                    ->orWhere('LeadMobileNo', 'LIKE', "%$search%")
                    ->orWhere('LeadEmailID', 'LIKE', "%$search%")
                    ->orWhere('LeadUniqueID', 'LIKE', "%$search%")
                    ->orWhere('LeadCompanyName', 'LIKE', "%$search%")
                    ->orWhere('mobile2', 'LIKE', "%$search%")
                    ->orWhereHas('contacthistorydata', function ($subQuery) use ($search) {
                        $subQuery->where('LeadContactName', 'LIKE', "%$search%")
                                ->orWhere('LeadContactPhone', 'LIKE', "%$search%");
                    });
                });
        $LeadSearch = $query->orderBy('LeadID', 'desc')->take(value: 10)->get();
        return response()->json($LeadSearch);
    }

    public function UpdateLeadType(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $validator = Validator::make($request->all(), [
            'TypeleadID' => 'required|string',
            'TypeLeadType' => 'required',
            'TypeLeadName' => 'required'
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->withInput()->with('Type', 'LeadSource');
        }
        // Validate Lead ID presence
        if (empty($request->input('TypeleadID')) || $request->input('ForleaTypeleadIDdID') == "0") {
            return back()->with('fail', 'Please select valid lead data.')->withInput()->with('Type', 'LeadSource');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('TypeleadID'))
            ->first();

        if (!$leadData) {
            return back()->with('fail', 'Lead not found.')->withInput()->with('Type', 'LeadSource');
        }
        $NewleadID = $leadData->LeadID;
        $LastTypeLeadName = $leadData->leadtype->LeadTypeName;

        // Update the lead status
        $leadData->LeadTypeID = $request->input('TypeLeadType');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->Lead_Remarks = Session::get('FullName') . " has changed the source from {$LastTypeLeadName} to {$request->input('TypeLeadName')}.";
        $leadData->save();
        $LeadHistoryAction = Session::get('FullName') . " has changed the source from {$LastTypeLeadName} to {$request->input('TypeLeadName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.";
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the category from {$LastTypeLeadName} to {$request->input('TypeLeadName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewleadID,
            'LeadHistoryStatus' => 'Lead Update',
            'LeadHistoryAction' => 'Lead Source Update',
            'LeadHistoryMessage' => Session::get('FullName') . " has changed the source from {$LastTypeLeadName} to {$request->input('TypeLeadName')}",
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Lead Source Update',
        //     'PushNotificationMessage' => $PushNotificationMessage,
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);
        return back()->with('success', 'Lead Source updated successfully!');
    }

    public function UpdateLeadSegment(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $validator = Validator::make($request->all(), [
            'SegmentleadID' => 'required|string',
            'SegmentLeadSegment' => 'required',
            'SegmentLeadName' => 'required'
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('fail', 'Validation failed. Please check the form inputs.')
                ->withInput()->with('Type', 'LeadCategory');
        }
        // Validate Lead ID presence
        if (empty($request->input('SegmentleadID')) || $request->input('SegmentleadID') == "0") {
            return back()->with('fail', 'Please select valid lead data.')->withInput()->with('Type', 'LeadSegment');
        }

        // Fetch lead data by LeadUniqueID
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $request->input('SegmentleadID'))
            ->first();

        if (!$leadData) {
            return back()->with('fail', 'Lead not found.')->withInput()->with('Type', 'LeadSegment');
        }
        $NewleadID = $leadData->LeadID;
        $LastSegmentLeadName = $leadData->product->ProductName;

        // Update the lead status
        $leadData->ProductID = $request->input('SegmentLeadSegment');
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->Lead_Remarks = Session::get('FullName') . " has changed the segment from {$LastSegmentLeadName} to {$request->input('SegmentLeadName')}.";
        $leadData->save();
        $LeadHistoryAction = Session::get('FullName') . " has changed the segment from {$LastSegmentLeadName} to {$request->input('SegmentLeadName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.";
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the category from {$LastSegmentLeadName} to {$request->input('SegmentLeadName')} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewleadID,
            'LeadHistoryStatus' => 'Lead Update',
            'LeadHistoryAction' => 'Lead Segment Update',
            'LeadHistoryMessage' => Session::get('FullName') . " has changed the segment from {$LastSegmentLeadName} to {$request->input('SegmentLeadName')}",
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => Session::get('ParentUserID'), // Notify the assigned user
            'PushNotificationFor' => 'Lead',
            'PushNotificationTitle' => 'Lead Segment Update',
            'PushNotificationMessage' => $PushNotificationMessage,
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return back()->with('success', 'Lead Segment updated successfully!');
    }

    public function updateLeadData(Request $request)
    {
        $validated = $request->validate([
            'attr'       => 'required|string',
            'type'       => 'required|string',
            'old_value'  => 'nullable|string',
            'new_value'  => 'required|string',
        ]);

        if (empty($validated['attr']) || $validated['attr'] === "0") {
            return response()->json([
                'success' => false,
                'message' => 'Please select valid lead data.'
            ], 422);
        }

        if ($validated['type'] == "LeadMobileNo") {
            $existingInLeads = LeadModel::where('LeadMobileNo', $validated['new_value'])->first();
            $existingUserContact = LeadContactHistoryModel::where('LeadContactPhone', $validated['new_value'])->first();
            if ($existingInLeads || $existingUserContact) {
                return response()->json(['success' => false, 'message' => 'Lead already exists with same details.'], 401);
            }
        }

        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadUniqueID", $validated['attr'])
            ->first();

        if (!$leadData) {
            return response()->json([
                'success' => false,
                'message' => 'Lead not found.'
            ], 401);
        }

        $NewLeadID = $leadData->LeadID;
        $NameValue = $leadData->{$validated['type']};

        $leadData->{$validated['type']} = $validated['new_value'];
        $leadData->UpdatedBy = Session::get('FullName');
        $leadData->UpdatedOn = now();
        $leadData->save();

        $LeadHistoryAction = "";
        $PushNotificationMessage = "";

        if ($validated['type'] == "LeadFullName") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the name from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "LeadEmailID") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the email id from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "LeadMobileNo") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the mobile no from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "LeadCompanyName") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the company name from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "StateName") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the state from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "FullAddress") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the address from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "NoOfUniforms") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the no. satff from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }
        else if ($validated['type'] == "AdditionalNote") {
            $LeadHistoryAction = Session::get('FullName') . " has changed the additional note from {$NameValue} to {$validated['new_value']}.";
            $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" . Session::get('FullName') . " has changed the email from {$NameValue} to {$validated['new_value']} assigned with the lead ID {$leadData->LeadUniqueID} for segment {$leadData->product->ProductName}.</a>";
        }

        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $NewLeadID,
            'LeadHistoryStatus' => 'Lead Details Update',
            'LeadHistoryAction' => $LeadHistoryAction,
            'LeadHistoryMessage' => '',
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'),
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Lead Details Update',
        //     'PushNotificationMessage' => $PushNotificationMessage,
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead detail updated successfully!',
            'lead_id' => $NewLeadID,
            'old_value' => $NameValue
        ]);
    }

    public function deletecontactData($id)
    {
        // Find the LeadContact record
        $LeadContact = LeadContactHistoryModel::where("LeadContactHistoryID", $id)->first();

        if (!$LeadContact) {
            return back()->with('error', 'Contact not found.');
        }

        // Get the related lead data
        $leadData = LeadModel::with('assignedUser', 'product', 'status')
            ->where("LeadID", $LeadContact->LeadID)
            ->first();

        // Prepare history and notification messages
        $LeadHistoryAction = Session::get('FullName') . " removed additional contact details. {$LeadContact->LeadContactPhone}";
        $PushNotificationMessage = "<a href='/manage-leads-enquiry-deatils?lead={$leadData->LeadUniqueID}'>" 
            . Session::get('FullName') . " removed additional contact details. {$LeadContact->LeadContactPhone}</a>";

        // Save lead history
        DB::table('mst_leadhistorydata')->insert([
            'LeadID' => $LeadContact->LeadID,
            'LeadHistoryStatus' => 'Contact Details',
            'LeadHistoryAction' => 'Contact Removed',
            'LeadHistoryMessage' => $LeadHistoryAction,
            'CreatedBy' => Session::get('FullName'),
            'CreatedOn' => now()
        ]);

        // Save push notification
        // DB::table('mst_pushnotificationdata')->insert([
        //     'loginID' => Session::get('loginID'),
        //     'loginIDTo' => Session::get('ParentUserID'), // Notify the parent user
        //     'PushNotificationFor' => 'Lead',
        //     'PushNotificationTitle' => 'Contact Removed',
        //     'PushNotificationMessage' => $PushNotificationMessage,
        //     'IsRead' => 0,
        //     'PostedDate' => now(),
        //     'UpdatedBy' => Session::get('FullName'),
        //     'UpdatedOn' => now()
        // ]);

        // Finally delete the contact
        $LeadContact->delete();

        return back()->with('success', 'Lead Contact deleted successfully!');
    }
}