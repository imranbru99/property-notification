<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyNotificationRecord extends Model
{
    protected $table = 'b0423_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'property_state', 'location_name', 'renewal_on'];

    protected $casts = ['available_on' => 'date', 'renewal_on' => 'date'];
}
