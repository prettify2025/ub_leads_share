<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadHistoryModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_leadhistorydata'; 

    // Set your primary key here
    protected $primaryKey = 'LeadHistoryID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['LeadID', 'LeadHistoryStatus', 'LeadHistoryAction', 'LeadHistoryMessage', 'CreatedBy', 'CreatedOn'];
}
