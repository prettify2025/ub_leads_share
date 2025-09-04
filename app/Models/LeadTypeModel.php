<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadTypeModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_leadtypedata'; 

    // Set your primary key here
    protected $primaryKey = 'LeadTypeID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['LeadTypeName', 'LeadTypeNameURL', 'ColorCodeText', 'ColorBackgroundText', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
