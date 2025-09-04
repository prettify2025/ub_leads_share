<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    use HasFactory;
    // Define the table name 
    protected $table = 'mst_productdata'; 

    // Set your primary key here
    protected $primaryKey = 'ProductID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['ProductName', 'ProductNameURL', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
