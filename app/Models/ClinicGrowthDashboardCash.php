<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicGrowthDashboardCash extends Model
{
    protected $table = 'b0311_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'net_amount', 'tax_amount', 'paid_amount'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
