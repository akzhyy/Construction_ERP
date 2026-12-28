<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'item_id',
        'warehouse_id',
        'type',
        'quantity',
        'reference_number',
        'notes',
        'movement_date',
    ];

    protected $casts = [
        'movement_date' => 'date',
        'quantity' => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}