<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadModel extends Model
{
    use HasFactory;
    // Define the table name 
    protected $table = 'mst_leaddata'; 
    // Set your primary key here
    protected $primaryKey = 'LeadID';     
    // If the table does not have timestamps, disable them
    public $timestamps = false;    
    // Specify the columns that are fillable
    protected $fillable = [ 'LeadUniqueID', 'loginID', 'LeadStatusID', 'LeadTypeID', 'LeadFor', 'ProductID', 'LeadCategoryID', 'ProductName', 'LeadCompanyName', 'LeadFullName', 'LeadMobileNo', 'LeadEmailID', 'LeadMessage', 'Lead_Remarks', 'FollowUp', 'CreatedBy', 'CreatedOn', 'PostedDate', 'UpdatedBy', 'UpdatedOn', 'LeadResponseTime', 'IsShift', 'StateName', 'FullAddress', 'NoOfUniforms', 'AdditionalNote'];

    public function assignedUser()
    {
        return $this->belongsTo(AdminLoginModel::class, 'loginID', 'loginID');
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'ProductID', 'ProductID');
    }

    public function leadtype()
    {
        return $this->belongsTo(LeadTypeModel::class, 'LeadTypeID', 'LeadTypeID');
    }

    public function status()
    {
        return $this->belongsTo(LeadStatusModel::class, 'LeadStatusID', 'LeadStatusID');
    }

    public function category()
    {
        return $this->belongsTo(LeadCategoryModel::class, 'LeadCategoryID', 'LeadCategoryID');
    }

    public function history()
    {
        return $this->hasMany(LeadHistoryModel::class, 'LeadID', 'LeadID')->orderBy('LeadHistoryID', 'desc');
    }

    public function otherdata()
    {
        return $this->hasMany(LeadOtherParameterModel::class, 'LeadID', 'LeadID');
    }

    public function contacthistorydata()
    {
        return $this->hasMany(LeadContactHistoryModel::class, 'LeadID', 'LeadID');
    }
}
