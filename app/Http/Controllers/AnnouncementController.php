<?php

namespace App\Http\Controllers;

use App\Models\AnnouncementModel;
use App\Models\AdminLoginModel;
use App\Models\AnnouncementUserModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    public function ManageAnnouncementList(Request $request)
    {
        if (Session::has('loginID')) {
            $roleID = Session::get('RoleID');
            if(intval($roleID) > 2){
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }

            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";          
            $query = AnnouncementModel::query();
            if($ActiveStatus != ""){
                $query->where('ActiveStatus','=', intval($ActiveStatus));
            }
            if($search != ""){
                $query->where('AnnouncementName', 'LIKE', "%$search%")->orWhere('AnnouncementNameURL', 'LIKE', "%$search%");
            }
            $Announcement = $query->Where("AnnouncementID", ">", 0)->orderBy('AnnouncementID', 'desc')->paginate($PageSize);
            return view('Announcement.ManageAnnouncementData', ['Announcement'=>$Announcement]);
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
                $Announcement = AnnouncementModel::findOrFail($id);
                return view('Announcement.AddUpdAnnouncementData', ['Announcement'=>$Announcement]);
            }
            else{                
                return view('Announcement.AddUpdAnnouncementData');
            }
        }
        else{
            return redirect('/login');
        }
    }

    public function SaveNewAnnouncement(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'AnnouncementName' => 'required',
            'Image' => 'required|image|mimes:jpg,png,jpeg,gif,svg',
        ]);
        //$existingUser = AnnouncementModel::where('AnnouncementName', $request->input('AnnouncementName'))->first();
        //if ($existingUser) {
        //    return redirect('/add-upd-announcement')->with('fail', 'Announcement already exists with same details.');
        //}
        $AnnouncementModel = new AnnouncementModel();
        $AnnouncementNameURL = Str::slug($request->input(key: 'AnnouncementName')); // Clean URL format
        $AnnouncementModel->AnnouncementName = $request->input('AnnouncementName');
        $AnnouncementModel->AnnouncementNameURL = $AnnouncementNameURL;
        $AnnouncementModel->AnnouncementTagline = $request->input('AnnouncementTagline');
        $AnnouncementModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $AnnouncementModel->PostedDate = date('Y-m-d H:i:s');
        $AnnouncementModel->CreatedBy = Session::get('FullName');
        $AnnouncementModel->CreatedOn = date('Y-m-d H:i:s');
        if ($request->hasFile('Image') && $request->file('Image')->isValid()) {
            $imageName = time() . '.' . $request->file('Image')->getClientOriginalExtension();
            $request->file('Image')->move(('OnlineImages/AnnouncementImages'), $imageName);
            $AnnouncementModel->Image = $imageName;
        }
        $AnnouncementModel->save();
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new Announcement',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a Announcement as named - ' . $request->input('AnnouncementName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return redirect('/manage-announcements')->with('success', 'Announcement added successfully!');
    }

    public function UpdateAnnouncement(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }        
        $roleID = Session::get('RoleID');
        if(intval($roleID) > 2){
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'AnnouncementName' => 'required'
        ]);
        //$existingUser = AnnouncementModel::where('AnnouncementID', '!=', $id)
        //    ->where(function($query) use ($request) {
        //        $query->where('AnnouncementName', $request->input('AnnouncementName'));
        //    })
        //    ->first();
        //if ($existingUser) {
        //    return redirect('/add-upd-announcement')->with('fail', 'Announcement already exists with same details.');
        //}
        $AnnouncementModel = AnnouncementModel::find($id);
        if (!$AnnouncementModel) {
            return back()->with('fail', 'Announcement not found.');
        }
        $AnnouncementNameURL = Str::slug($request->input(key: 'AnnouncementName')); // Clean URL format
        $AnnouncementModel->AnnouncementName = $request->input('AnnouncementName');
        $AnnouncementModel->AnnouncementNameURL = $AnnouncementNameURL;
        $AnnouncementModel->AnnouncementTagline = $request->input('AnnouncementTagline');
        $AnnouncementModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $AnnouncementModel->UpdatedBy = Session::get('FullName');
        $AnnouncementModel->UpdatedOn = date('Y-m-d H:i:s');
        if ($request->hasFile('Image') && $request->file('Image')->isValid()) {
            $imageName = time() . '.' . $request->file('Image')->getClientOriginalExtension();
            $request->file('Image')->move(('OnlineImages/AnnouncementImages'), $imageName);
            $AnnouncementModel->Image = $imageName;
        }
        $AnnouncementModel->save();
        return redirect('/manage-announcements')->with('success', 'Announcement updated successfully!');
    }
}