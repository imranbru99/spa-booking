<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaBookingSupply extends Model
{
    protected $table = 'b0599_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'contact_name', 'min_order', 'contract_until', 'warehouse_name'];

    protected $casts = ['contract_until' => 'date'];
}
