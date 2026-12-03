<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaBookingDiary extends Model
{
    protected $table = 'b0599_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'severity', 'witness_name', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
