<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicGrowthDashboardDiary extends Model
{
    protected $table = 'b0311_diary';

    protected $fillable = ['next_step', 'happened_at', 'follow_up_on', 'entry_body', 'severity', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
