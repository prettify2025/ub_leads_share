<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadOtherParameterModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_leadotherparameterdata'; 

    // Set your primary key here
    protected $primaryKey = 'LeadOtherParameterID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['LeadID', 'LeadOtherParameterTitle', 'LeadOtherParameterValue', 'UpdatedBy', 'UpdatedOn'];
}
