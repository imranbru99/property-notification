<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyNotificationDiary extends Model
{
    protected $table = 'b0423_diary';

    protected $fillable = ['next_step', 'closed_flag', 'entry_body', 'severity', 'cost_impact', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
