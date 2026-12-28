<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'warehouse_code',
        'name',
        'type',
        'address',
        'contact_person',
        'phone',
        'status',
    ];

    // Get all stock movements for this warehouse
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Get all inventory records for this warehouse
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }
}