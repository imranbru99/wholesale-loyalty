<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleLoyaltyCash extends Model
{
    protected $table = 'b0820_cash';

    protected $fillable = ['reference_code', 'currency_code', 'money_note', 'issued_on', 'method_name', 'money_state'];

    protected $casts = ['issued_on' => 'date'];
}
