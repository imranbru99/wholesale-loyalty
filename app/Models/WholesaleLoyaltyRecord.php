<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleLoyaltyRecord extends Model
{
    protected $table = 'b0820_record';

    protected $fillable = ['member_code', 'points_balance', 'last_visit_on', 'reference_code', 'balance_due', 'condition_note'];

    protected $casts = ['last_visit_on' => 'date', 'balance_due' => 'decimal:2'];
}
