<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_roledata'; 

    // Set your primary key here
    protected $primaryKey = 'RoleID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['RoleName', 'RoleNameURL', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
