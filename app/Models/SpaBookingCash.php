<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaBookingCash extends Model
{
    protected $table = 'b0599_cash';

    protected $fillable = ['money_title', 'net_amount', 'method_name', 'money_state', 'reference_code', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2'];
}
