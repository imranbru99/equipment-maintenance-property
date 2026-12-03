<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenancePropertyCrew extends Model
{
    protected $table = 'b0444_crew';

    protected $fillable = ['station_name', 'skill_name', 'review_on', 'overtime_ok', 'badge_code', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'active_crew' => 'boolean'];
}
