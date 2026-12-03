<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenancePropertyCash extends Model
{
    protected $table = 'b0444_cash';

    protected $fillable = ['currency_code', 'late_fee', 'money_note', 'tax_amount', 'chase_on', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
