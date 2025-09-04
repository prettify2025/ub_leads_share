<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PushNotificationModel extends Model
{
    use HasFactory;
    // Define the table name
    protected $table = 'mst_pushnotificationdata'; 

    // Set your primary key here
    protected $primaryKey = 'PushNotificationID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['loginID', 'loginIDTo', 'PushNotificationFor', 'PushNotificationTitle', 'PushNotificationMessage', 'UpdatedBy', 'UpdatedOn'];

    public function notificationaddby()
    {
        return $this->belongsTo('App\Models\AdminLoginModel', 'loginID', 'loginID')
                    ->select('loginID', 'FullName', 'EmailID', 'PhoneNo');
    }

    public function notificationsednto()
    {
        return $this->belongsTo('App\Models\AdminLoginModel', 'loginIDTo', 'loginID')
                    ->select('loginID', 'FullName', 'EmailID', 'PhoneNo');
    }
}
