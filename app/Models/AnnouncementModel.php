<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementModel extends Model
{
    use HasFactory;
    // Define the table name 
    protected $table = 'mst_announcementdata'; 

    // Set your primary key here
    protected $primaryKey = 'AnnouncementID'; 
    
    // If the table does not have timestamps, disable them
    public $timestamps = false;
    
    // Specify the columns that are fillable
    protected $fillable = ['AnnouncementName', 'AnnouncementNameURL', 'AnnouncementTagline', 'Image', 'ActiveStatus', 'PostedDate', 'UpdatedBy', 'UpdatedOn'];
}
