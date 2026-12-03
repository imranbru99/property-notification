<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyNotificationParty extends Model
{
    protected $table = 'b0423_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'location_name', 'window_start', 'tax_amount'];

    protected $casts = ['since_on' => 'date', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
