<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenancePropertyDiary extends Model
{
    protected $table = 'b0444_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'closed_flag', 'severity', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
