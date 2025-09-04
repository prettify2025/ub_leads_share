<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\LeadStatusController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadCategoryController;
use App\Http\Controllers\LeadTypeController;
use App\Http\Controllers\OtheController;
use App\Http\Controllers\AutoSchedulerController;


Route::get('/', [AdminLoginController::class, 'index']);
Route::get('/login', [AdminLoginController::class, 'index']);
Route::post('/login-now', [AdminLoginController::class, 'LoginCheck']);
Route::post('/update-menu-hide', [AdminLoginController::class, 'updateMenuHide']);
Route::post('/change-password', [AdminLoginController::class, 'UpdatePassword']);
Route::get('/logout', [AdminLoginController::class, 'Logout']);

Route::get('/dashboard', [AdminLoginController::class, 'AdminDashboardData']);
Route::get('/dashboard/chart', [AdminLoginController::class, 'BindChartByAjax']);
Route::get('/dashboard/schedule', [AdminLoginController::class, 'BindScheduleByAjax']);
Route::get('/dashboard/convert', [AdminLoginController::class, 'BindTotalConvertByAjax']);
Route::get('/dashboard/bar', [AdminLoginController::class, 'BindBarByAjax']);

Route::get('/get-user-list-data', [AdminLoginController::class, 'GetUserListData']);
Route::get('/manage-user-list', [AdminLoginController::class, 'ManageUserList']);
Route::get('/add-upd-user-list', [AdminLoginController::class, 'FillData']); 
Route::post('/add-upd-user-list', [AdminLoginController::class, 'SaveNewUser']);
Route::put('/add-upd-user-list/{id}', [AdminLoginController::class, 'UpdateNewUser']);

Route::get('/manage-segments', [ProductController::class, 'ManageProductList']);
Route::get('/add-upd-segment', [ProductController::class, 'FillData']); 
Route::post('/add-upd-segment', [ProductController::class, 'SaveNewProduct']);
Route::put('/add-upd-segment/{id}', [ProductController::class, 'UpdateProduct']);

Route::get('/manage-announcements', [AnnouncementController::class, 'ManageAnnouncementList']);
Route::get('/add-upd-announcement', [AnnouncementController::class, 'FillData']); 
Route::post('/add-upd-announcement', [AnnouncementController::class, 'SaveNewAnnouncement']);
Route::put('/add-upd-announcement/{id}', [AnnouncementController::class, 'UpdateAnnouncement']);

Route::get('/manage-leads-status', [LeadStatusController::class, 'ManageLeadStatusList']);
Route::get('/add-upd-lead-status', [LeadStatusController::class, 'FillData']); 
Route::post('/add-upd-lead-status', [LeadStatusController::class, 'SaveNewLeadStatus']);
Route::put('/add-upd-lead-status/{id}', [LeadStatusController::class, 'UpdateLeadStatus']);

Route::get('/manage-categorys', [LeadCategoryController::class, 'ManageLeadCategoryList']);
Route::get('/add-upd-category', [LeadCategoryController::class, 'FillData']); 
Route::post('/add-upd-category', [LeadCategoryController::class, 'SaveNewLeadCategory']);
Route::put('/add-upd-category/{id}', [LeadCategoryController::class, 'UpdateLeadCategory']);

Route::get('/manage-source', [LeadTypeController::class, 'ManageLeadTypeList']);
Route::get('/add-upd-source', [LeadTypeController::class, 'FillData']); 
Route::post('/add-upd-source', [LeadTypeController::class, 'SaveNewLeadType']);
Route::put('/add-upd-source/{id}', [LeadTypeController::class, 'UpdateLeadType']);

Route::get('/manage-leads-enquiry', [LeadController::class, 'ManageLeadList']);
Route::get('/manage-leads-enquiry-deatils', [LeadController::class, 'ManageLeadData']);
Route::post('/add-new-lead', [LeadController::class, 'SaveNewLead']);
Route::post('/upd-lead-status', [LeadController::class, 'UpdateLeadStatus']);
Route::post('/upd-lead-deatils', [LeadController::class, 'UpdateLeadDeatils']);
Route::post('/lead-shift', [LeadController::class, 'LeadShift']);
Route::post('/add-new-contact', [LeadController::class, 'SaveNewLeadContact']);
Route::post('/upd-lead-for', [LeadController::class, 'UpdateLeadFor']);
Route::post('/upd-lead-category', [LeadController::class, 'UpdateLeadCategory']);
Route::post('/upd-lead-type', [LeadController::class, 'UpdateLeadType']);
Route::post('/upd-lead-segment', [LeadController::class, 'UpdateLeadSegment']);
Route::post('/import-excel-lead', [LeadController::class, 'ImportFromExcel']);
Route::get('/lead-export-to-excel', [LeadController::class, 'ExportToExcel']);
Route::post('/bulk-lead-shift', [LeadController::class, 'BulkLeadUpdateData']);
Route::delete('/bulk-delete-lead', [LeadController::class, 'BulkLeadDeleteData']);
Route::get('/lead-search/{search}', [LeadController::class, 'SearchLeadData']);
//Route::get('/upd-lead-code', [LeadController::class, 'UpdateCodedata']);
Route::post('/update-lead-data', [LeadController::class, 'updateLeadData']);
Route::delete('/contact-delete/{id}', [LeadController::class, 'deletecontactData']);

Route::post('/add-upd-reminder', [ReminderController::class, 'SaveNewReminder']);

Route::get('/activity-logs', [LeadController::class, 'ActivityLogs']);
Route::get('/my-profile', [AdminLoginController::class, 'FillProfile']);
Route::put('/update-my-profile', [AdminLoginController::class, 'UpdateProfile']);
Route::get('/notification', [OtheController::class, 'SelectAllNotification']);
Route::get('/save/push-notification-token', [OtheController::class, 'storeDeviceToken']);

Route::get('/auto-scheduler-fetch-reminder', [AutoSchedulerController::class, 'AutoSchedulerReminder']);
Route::get('/auto-scheduler-fetch-snooz-reminder', [AutoSchedulerController::class, 'AutoSchedulerReminderSnooz']);
Route::get('/stop-reminder/{id}', [AutoSchedulerController::class, 'StopReminderSnooz']);
Route::get('/snooz-reminder/{id}', [AutoSchedulerController::class, 'SnoozeReminder']);
Route::get('/read-now', [AutoSchedulerController::class, 'IsReadNow']);