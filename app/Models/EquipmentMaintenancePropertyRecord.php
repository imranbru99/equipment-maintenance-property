<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenancePropertyRecord extends Model
{
    protected $table = 'b0444_record';

    protected $fillable = ['property_code', 'address_line', 'listing_price', 'quantity_count', 'balance_due', 'condition_note'];

    protected $casts = ['listing_price' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
