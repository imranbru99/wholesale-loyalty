<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleLoyaltyCrew extends Model
{
    protected $table = 'b0820_crew';

    protected $fillable = ['phone_no', 'hired_on', 'hours_week', 'skill_name', 'overtime_ok', 'hourly_rate'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
