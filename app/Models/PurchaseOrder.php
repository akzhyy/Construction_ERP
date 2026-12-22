<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number','client_id','po_date','expected_date','reference_no',
        'status','subtotal','tax_amount','discount','grand_total','notes'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}