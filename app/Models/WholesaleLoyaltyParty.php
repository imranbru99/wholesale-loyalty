<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleLoyaltyParty extends Model
{
    protected $table = 'b0820_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'money_amount', 'balance_due', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
