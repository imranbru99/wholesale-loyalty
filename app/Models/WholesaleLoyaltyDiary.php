<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleLoyaltyDiary extends Model
{
    protected $table = 'b0820_diary';

    protected $fillable = ['owner_name', 'location_name', 'severity', 'attachment_ref', 'minutes_spent', 'diary_note'];

    protected $casts = [];
}
