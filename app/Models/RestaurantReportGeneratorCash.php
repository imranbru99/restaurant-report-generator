<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReportGeneratorCash extends Model
{
    protected $table = 'b0127_cash';

    protected $fillable = ['money_title', 'net_amount', 'paid_amount', 'chase_on', 'approved_flag', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}
