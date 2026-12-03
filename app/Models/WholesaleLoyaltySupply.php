<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleLoyaltySupply extends Model
{
    protected $table = 'b0820_supply';

    protected $fillable = ['tax_number', 'currency_code', 'pack_qty', 'last_cost', 'next_delivery', 'preferred'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
