<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyNotificationSupply extends Model
{
    protected $table = 'b0423_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'warehouse_name', 'tax_number', 'lead_days', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'preferred' => 'boolean'];
}
