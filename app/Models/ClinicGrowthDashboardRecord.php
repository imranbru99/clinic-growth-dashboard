<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicGrowthDashboardRecord extends Model
{
    protected $table = 'b0311_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'owner_name', 'external_ref', 'renewal_on'];

    protected $casts = ['fee_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
