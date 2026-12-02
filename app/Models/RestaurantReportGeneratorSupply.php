<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReportGeneratorSupply extends Model
{
    protected $table = 'b0127_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'preferred', 'contract_until', 'warehouse_name', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
