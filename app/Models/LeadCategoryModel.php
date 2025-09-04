<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadCategoryModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_leadcategorydata'; 

    // Set your primary key here
    protected $primaryKey = 'LeadCategoryID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['LeadCategoryName', 'LeadCategoryNameURL', 'ColorCodeText', 'ColorBackgroundText', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
