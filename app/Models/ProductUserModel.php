<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductUserModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_productuserdata'; 

    // Set your primary key here
    protected $primaryKey = 'ProductUserID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['ProductID', 'loginID', 'TotalLeadAssigned', 'UpdatedBy', 'UpdatedOn'];
}
