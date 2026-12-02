<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReportGeneratorRecord extends Model
{
    protected $table = 'b0127_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'handler_name', 'window_start', 'source_name'];

    protected $casts = ['window_start' => 'datetime'];
}
