<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaBookingParty extends Model
{
    protected $table = 'b0599_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'window_start', 'window_end', 'balance_due'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
