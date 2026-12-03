<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicGrowthDashboardParty extends Model
{
    protected $table = 'b0311_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'consent_on_file', 'since_on'];

    protected $casts = ['next_visit' => 'date', 'consent_on_file' => 'boolean', 'since_on' => 'date'];
}
