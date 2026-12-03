<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyNotificationCash extends Model
{
    protected $table = 'b0423_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'approved_flag', 'net_amount', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean', 'net_amount' => 'decimal:2'];
}
