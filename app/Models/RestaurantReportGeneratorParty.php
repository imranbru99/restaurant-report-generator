<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantReportGeneratorParty extends Model
{
    protected $table = 'b0127_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'open_balance', 'external_ref'];

    protected $casts = ['open_balance' => 'decimal:2'];
}
