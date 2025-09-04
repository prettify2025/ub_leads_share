<?php

namespace App\Http\Controllers;

use App\Models\ReminderModel;
use App\Models\AdminLoginModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ReminderController extends Controller
{
    public function SaveNewReminder(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $request->validate([
            'ReminderName' => 'required',
            'ReminderDescription' => 'required',
            'PostedDate' => 'required'
        ]);
        // $existingUser = ReminderModel::where('ReminderName', $request->input('ReminderName'))->first();
        // if ($existingUser) {
        //     return back()->with('fail', 'Reminder already exists with same time.');
        // }
        $LeadStatusModel = new ReminderModel();
        $LeadStatusModel->loginID = Session::get('loginID');
        $LeadStatusModel->ReminderName = $request->input('ReminderName');
        $LeadStatusModel->ReminderDescription = $request->input('ReminderDescription');
        $LeadStatusModel->PostedDate = $request->input('PostedDate');
        $LeadStatusModel->CreatedBy = Session::get('FullName');
        $LeadStatusModel->CreatedOn = date('Y-m-d H:i:s');
        $LeadStatusModel->ReminderOff = 0;
        $LeadStatusModel->save();
        
        DB::table('mst_pushnotificationdata')->insert([
            'loginID' => Session::get('loginID'),
            'loginIDTo' => 1,
            'PushNotificationFor' => 'Super Admin',
            'PushNotificationTitle' => 'Add a new Reminder',
            'PushNotificationMessage' => Session::get('FullName') . ' has added a reminder named - ' . $request->input('LeadStatusName'),
            'IsRead' => 0,                      
            'PostedDate' => now(),
            'UpdatedBy' => Session::get('FullName'),
            'UpdatedOn' => now()
        ]);
        return back()->with('success', 'Reminder added successfully!');
    }
}