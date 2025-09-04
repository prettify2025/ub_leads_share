<?php

namespace App\Http\Controllers;

use App\Models\LeadStatusModel;
use App\Models\AdminLoginModel;
use App\Models\LeadStatusUserModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LeadStatusController extends Controller
{
    public function ManageLeadStatusList(Request $request)
    {
        if (Session::has('loginID')) {            
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";          
            $query = LeadStatusModel::query();
            if($ActiveStatus != ""){
                $query->where('ActiveStatus','=', intval($ActiveStatus));
            }
            if($search != ""){
                $query->where('UserCode', 'LIKE', "%$search%")->orWhere('LeadStatusName', 'LIKE', "%$search%")->orWhere('LeadStatusNameURL	', 'LIKE', "%$search%");
            }
            $LeadStatus = $query->Where("LeadStatusID", ">", 0)->orderBy('LeadStatusID', 'desc')->paginate($PageSize);
            return view('LeadManagmentSystem.ManageLeadStatusData', ['LeadStatus'=>$LeadStatus]);
        }
        else{
            return redirect('/login');
        }
    }

    public function FillData(Request $request)
    {
        if (Session::has('loginID')) {  
            $id = $request['id'] ?? "";
            if($id  != "") {
                $LeadStatus = LeadStatusModel::findOrFail($id);
                return view('LeadManagmentSystem.AddUpdLeadStatusData', ['LeadStatus'=>$LeadStatus]);
            }
            else{                
                return view('LeadManagmentSystem.AddUpdLeadStatusData');
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function SaveNewLeadStatus(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $request->validate([
            'LeadStatusName' => 'required'
        ]);
        $existingUser = LeadStatusModel::where('LeadStatusName', $request->input('LeadStatusName'))->first();
        if ($existingUser) {
            return back()->with('fail', 'Lead Status already exists with same details.');
        }
        $LeadStatusModel = new LeadStatusModel();
        $LeadStatusNameURL = Str::slug($request->input(key: 'LeadStatusName')); // Clean URL format
        $LeadStatusModel->LeadStatusName = $request->input('LeadStatusName');
        $LeadStatusModel->LeadStatusNameURL = $LeadStatusNameURL;
        $LeadStatusModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $LeadStatusModel->LeadFollowUp = $request->input('LeadFollowUp') == 'on' ? 1 : 0;
        $LeadStatusModel->PostedDate = date('Y-m-d H:i:s');
        $LeadStatusModel->CreatedBy = Session::get('FullName');
        $LeadStatusModel->CreatedOn = date('Y-m-d H:i:s');
        $LeadStatusModel->save();
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new Lead Status',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a new Lead Status named - ' . $request->input('LeadStatusName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-leads-status')->with('success', 'Lead Status added successfully!');
    }

    public function UpdateLeadStatus(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }

        $request->validate([
            'LeadStatusName' => 'required'
        ]);

        // Check for duplicates
        $existingUser = LeadStatusModel::where('LeadStatusID', '!=', $id)
            ->where('LeadStatusName', $request->input('LeadStatusName'))
            ->first();

        if ($existingUser) {
            return back()->with('fail', 'Lead Status already exists with same details.');
        }

        // Fetch the existing record
        $LeadStatusModel = LeadStatusModel::find($id);
        if (!$LeadStatusModel) {
            return back()->with('fail', 'Lead Status not found.');
        }

        // Update values
        $LeadStatusNameURL = Str::slug($request->input('LeadStatusName'));
        $LeadStatusModel->LeadStatusName = $request->input('LeadStatusName');
        $LeadStatusModel->LeadStatusNameURL = $LeadStatusNameURL;
        $LeadStatusModel->ActiveStatus = $request->has('ActiveStatus') ? 1 : 0;
        $LeadStatusModel->LeadFollowUp = $request->has('LeadFollowUp') ? 1 : 0;
        $LeadStatusModel->UpdatedBy = Session::get('FullName');
        $LeadStatusModel->UpdatedOn = now();
        $LeadStatusModel->save();

        // Log notification
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Update Lead Status profile',
            'PushNotificationMessage' => Session::get('FullName') . ' has updated the Lead Status name to - ' . $request->input('LeadStatusName'),
            'IsRead' => 0,
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);

        return redirect('/manage-leads-status')->with('success', 'Lead Status updated successfully!');
    }
}