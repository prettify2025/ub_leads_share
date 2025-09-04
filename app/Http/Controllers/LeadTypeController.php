<?php

namespace App\Http\Controllers;

use App\Models\LeadTypeModel;
use App\Models\AdminLoginModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LeadTypeController extends Controller
{
    public function ManageLeadTypeList(Request $request)
    {
        if (Session::has('loginID')) {
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";          
            $query = LeadTypeModel::query();
            if($ActiveStatus != ""){
                $query->where('ActiveStatus','=', intval($ActiveStatus));
            }
            if($search != ""){
                $query->where('UserCode', 'LIKE', "%$search%")->orWhere('LeadTypeName', 'LIKE', "%$search%")->orWhere('LeadTypeNameURL	', 'LIKE', "%$search%");
            }
            $LeadType = $query->Where("LeadTypeID", ">", 0)->orderBy('LeadTypeID', 'desc')->paginate($PageSize);
            return view('LeadManagmentSystem.ManageLeadTypeData', ['LeadType'=>$LeadType]);
        }
        else{
            return redirect('/login');
        }
    }

    public function FillData(Request $request)
    {
        if (Session::has('loginID')) { 
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            } 
            $id = $request['id'] ?? "";
            if($id  != "") {
                $LeadType = LeadTypeModel::findOrFail($id);
                return view('LeadManagmentSystem.AddUpdLeadTypeData', ['LeadType'=>$LeadType]);
            }
            else{                
                return view('LeadManagmentSystem.AddUpdLeadTypeData');
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function SaveNewLeadType(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'LeadTypeName' => 'required'
        ]);
        $existingUser = LeadTypeModel::where('LeadTypeName', $request->input('LeadTypeName'))->first();
        if ($existingUser) {
            return redirect('/add-upd-source')->with('fail', 'Category already exists with same details.');
        }
        $LeadTypeModel = new LeadTypeModel();
        $LeadTypeNameURL = Str::slug($request->input(key: 'LeadTypeName')); // Clean URL format
        $LeadTypeModel->LeadTypeName = $request->input('LeadTypeName');
        $LeadTypeModel->LeadTypeNameURL = $LeadTypeNameURL;
        $LeadTypeModel->ColorCodeText = $request->input('ColorCodeText');
        $LeadTypeModel->ColorBackgroundText = $request->input('ColorBackgroundText');
        $LeadTypeModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $LeadTypeModel->PostedDate = date('Y-m-d H:i:s');
        $LeadTypeModel->CreatedBy = Session::get('FullName');
        $LeadTypeModel->CreatedOn = date('Y-m-d H:i:s');
        $LeadTypeModel->save();
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new Category',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a new source named - ' . $request->input('LeadTypeName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-source')->with('success', 'Source added successfully!');
    }

    public function UpdateLeadType(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'LeadTypeName' => 'required'
        ]);
        $existingUser = LeadTypeModel::where('LeadTypeID', '!=', $id)
            ->where(function($query) use ($request) {
                $query->where('LeadTypeName', $request->input('LeadTypeName'));
            })
            ->first();
        if ($existingUser) {
            return redirect('/add-upd-source')->with('fail', 'Source already exists with same details.');
        }
        $LeadTypeModel = LeadTypeModel::find($id);
        if (!$LeadTypeModel) {
            return back()->with('fail', 'LeadType not found.');
        }
        $LeadTypeNameURL = Str::slug($request->input(key: 'LeadTypeName')); // Clean URL format
        $LeadTypeModel->LeadTypeName = $request->input('LeadTypeName');
        $LeadTypeModel->LeadTypeNameURL = $LeadTypeNameURL;
        $LeadTypeModel->ColorCodeText = $request->input('ColorCodeText');
        $LeadTypeModel->ColorBackgroundText = $request->input('ColorBackgroundText');
        $LeadTypeModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $LeadTypeModel->UpdatedBy = Session::get('FullName');
        $LeadTypeModel->UpdatedOn = date('Y-m-d H:i:s');
        $LeadTypeModel->save();
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Update Source',
            'PushNotificationMessage' => Session::get('FullName') . ' has updated a category the name as - ' . $request->input('LeadTypeName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-source')->with('success', 'LeadType updated successfully!');
    }
}