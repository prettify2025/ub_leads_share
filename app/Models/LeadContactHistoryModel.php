<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadContactHistoryModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_leadcontacthistorydata'; 

    // Set your primary key here
    protected $primaryKey = 'LeadContactHistoryID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['LeadID', 'LeadContactName', 'LeadContactDesignation', 'LeadContactPhone', 'LeadContactEmail', 'CreatedBy', 'CreatedOn'];
}
