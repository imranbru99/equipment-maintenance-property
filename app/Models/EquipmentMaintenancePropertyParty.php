<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenancePropertyParty extends Model
{
    protected $table = 'b0444_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'account_note', 'owner_name', 'window_start'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime'];
}
