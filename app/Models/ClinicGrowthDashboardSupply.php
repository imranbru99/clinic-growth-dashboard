<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicGrowthDashboardSupply extends Model
{
    protected $table = 'b0311_supply';

    protected $fillable = ['sku_code', 'last_cost', 'contact_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
