<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReportGeneratorDiary extends Model
{
    protected $table = 'b0127_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'entry_body', 'minutes_spent', 'cost_impact', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
