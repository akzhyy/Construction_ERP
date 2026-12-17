<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'company_name', 'contact_person',
        'email', 'phone', 'alternate_phone', 'website',
        'address', 'city', 'state', 'pincode', 'country',
        'gst_number', 'pan_number', 'supplier_type',
        'bank_name', 'account_number', 'ifsc_code', 'branch_name',
        'notes', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}