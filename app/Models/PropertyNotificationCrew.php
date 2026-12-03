<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyNotificationCrew extends Model
{
    protected $table = 'b0423_crew';

    protected $fillable = ['skill_name', 'review_on', 'overtime_ok', 'hired_on', 'hours_week', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
