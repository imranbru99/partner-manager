<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerManagerParty extends Model
{
    protected $table = 'b0965_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'channel_name', 'location_name', 'quantity_count'];

    protected $casts = [];
}
