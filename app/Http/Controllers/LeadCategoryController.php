<?php

namespace App\Http\Controllers;

use App\Models\LeadCategoryModel;
use App\Models\AdminLoginModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LeadCategoryController extends Controller
{
    public function ManageLeadCategoryList(Request $request)
    {
        if (Session::has('loginID')) {
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";          
            $query = LeadCategoryModel::query();
            if($ActiveStatus != ""){
                $query->where('ActiveStatus','=', intval($ActiveStatus));
            }
            if($search != ""){
                $query->where('UserCode', 'LIKE', "%$search%")->orWhere('LeadCategoryName', 'LIKE', "%$search%")->orWhere('LeadCategoryNameURL	', 'LIKE', "%$search%");
            }
            $LeadCategory = $query->Where("LeadCategoryID", ">", 0)->orderBy('LeadCategoryID', 'desc')->paginate($PageSize);
            return view('LeadManagmentSystem.ManageLeadCategoryData', ['LeadCategory'=>$LeadCategory]);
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
                $LeadCategory = LeadCategoryModel::findOrFail($id);
                return view('LeadManagmentSystem.AddUpdLeadCategoryData', ['LeadCategory'=>$LeadCategory]);
            }
            else{                
                return view('LeadManagmentSystem.AddUpdLeadCategoryData');
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function SaveNewLeadCategory(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'LeadCategoryName' => 'required'
        ]);
        $existingUser = LeadCategoryModel::where('LeadCategoryName', $request->input('LeadCategoryName'))->first();
        if ($existingUser) {
            return redirect('/add-upd-category')->with('fail', 'Category already exists with same details.');
        }
        $LeadCategoryModel = new LeadCategoryModel();
        $LeadCategoryNameURL = Str::slug($request->input(key: 'LeadCategoryName')); // Clean URL format
        $LeadCategoryModel->LeadCategoryName = $request->input('LeadCategoryName');
        $LeadCategoryModel->LeadCategoryNameURL = $LeadCategoryNameURL;
        $LeadCategoryModel->ColorCodeText = $request->input('ColorCodeText');
        $LeadCategoryModel->ColorBackgroundText = $request->input('ColorBackgroundText');
        $LeadCategoryModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $LeadCategoryModel->PostedDate = date('Y-m-d H:i:s');
        $LeadCategoryModel->CreatedBy = Session::get('FullName');
        $LeadCategoryModel->CreatedOn = date('Y-m-d H:i:s');
        $LeadCategoryModel->save();
        $UserBox = $request->input('UserBox', []);
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new Category',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a new category named - ' . $request->input('LeadCategoryName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-categorys')->with('success', 'Category added successfully!');
    }

    public function UpdateLeadCategory(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'LeadCategoryName' => 'required'
        ]);
        $existingUser = LeadCategoryModel::where('LeadCategoryID', '!=', $id)
            ->where(function($query) use ($request) {
                $query->where('LeadCategoryName', $request->input('LeadCategoryName'));
            })
            ->first();
        if ($existingUser) {
            return redirect('/add-upd-category')->with('fail', 'LeadCategory already exists with same details.');
        }
        $LeadCategoryModel = LeadCategoryModel::find($id);
        if (!$LeadCategoryModel) {
            return back()->with('fail', 'LeadCategory not found.');
        }
        $LeadCategoryNameURL = Str::slug($request->input(key: 'LeadCategoryName')); // Clean URL format
        $LeadCategoryModel->LeadCategoryName = $request->input('LeadCategoryName');
        $LeadCategoryModel->LeadCategoryNameURL = $LeadCategoryNameURL;
        $LeadCategoryModel->ColorCodeText = $request->input('ColorCodeText');
        $LeadCategoryModel->ColorBackgroundText = $request->input('ColorBackgroundText');
        $LeadCategoryModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $LeadCategoryModel->UpdatedBy = Session::get('FullName');
        $LeadCategoryModel->UpdatedOn = date('Y-m-d H:i:s');
        $LeadCategoryModel->save();
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Update LeadCategory profile',
            'PushNotificationMessage' => Session::get('FullName') . ' has updated a category the name as - ' . $request->input('LeadCategoryName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-categorys')->with('success', 'LeadCategory updated successfully!');
    }
}