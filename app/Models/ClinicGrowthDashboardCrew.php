<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicGrowthDashboardCrew extends Model
{
    protected $table = 'b0311_crew';

    protected $fillable = ['phone_no', 'hours_week', 'station_name', 'badge_code', 'crew_note', 'shift_name'];

    protected $casts = [];
}
