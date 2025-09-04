<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class AdminLoginModel extends Model

{

    use HasFactory;

    // Define the table name

    protected $table = 'mst_userdata'; 

    // Set your primary key here

    protected $primaryKey = 'loginID'; 



    // If the table does not have timestamps like `created_at` and `updated_at`, set this property to false

    public $timestamps = false;



    // Specify the columns that are fillable

    protected $fillable = ['ParentUserID', 'RoleID', 'UserCode', 'UserName', 'Passwords', 'UserGender', 'FullName', 'EmailID', 'PhoneNo', 'Image', 'FullAddress', 'ActiveStatus', 'IsDelete', 'LastLeadAssignedOn', 'RegisterDate', 'LastLoginDate', 'CreatedBy', 'CreatedOn', 'UpdatedBy', 'UpdatedOn', 'TotalDayFollowUp'];

    public function reportingmanager()
    {
        return $this->belongsTo('App\Models\AdminLoginModel', 'ParentUserID', 'loginID')
                    ->select('loginID', 'FullName', 'EmailID', 'PhoneNo');
    }
    
    public function roledd()
    {
        return $this->belongsTo('App\Models\RoleModel', 'RoleID', 'RoleID')
                    ->select('RoleID', 'RoleName', 'RoleNameURL');
    }

    
}

