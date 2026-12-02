<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReportGeneratorCrew extends Model
{
    protected $table = 'b0127_crew';

    protected $fillable = ['crew_name', 'phone_no', 'review_on', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
