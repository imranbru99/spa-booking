<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaBookingRecord extends Model
{
    protected $table = 'b0599_record';

    protected $fillable = ['folio_no', 'room_code', 'reference_code', 'owner_name', 'channel_name', 'sequence_no'];

    protected $casts = [];
}
