<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpaBookingCrew extends Model
{
    protected $table = 'b0599_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'active_crew', 'skill_name', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
