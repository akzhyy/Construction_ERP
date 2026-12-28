<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'item_code',
        'name',
        'category_id',
        'unit',
        'default_rate',
        'minimum_stock',
        'hsn_code',
        'status',
    ];

    // An item belongs to one category
    public function category()
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
