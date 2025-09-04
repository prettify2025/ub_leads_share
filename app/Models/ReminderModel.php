<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderModel extends Model
{
    use HasFactory;
    // Define the table name 
    protected $table = 'mst_reminderdata'; 

    // Set your primary key here
    protected $primaryKey = 'ReminderID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['loginID', 'ReminderName', 'ReminderDescription', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn', 'ReminderOff'];

    public function assignedUser()
    {
        return $this->belongsTo(AdminLoginModel::class, 'loginID', 'loginID');
    }
}
