<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenancePropertySupply extends Model
{
    protected $table = 'b0444_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'pack_qty', 'min_order', 'warehouse_name'];

    protected $casts = [];
}
