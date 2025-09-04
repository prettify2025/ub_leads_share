<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadStatusModel extends Model
{
    use HasFactory;
    // Define the table name 
    protected $table = 'mst_leadstatusdata'; 

    // Set your primary key here
    protected $primaryKey = 'LeadStatusID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['LeadStatusName', 'LeadStatusNameURL', 'LeadStatusCode', 'LeadStatusClass', 'ActiveStatus', 'DisplayOrder', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
