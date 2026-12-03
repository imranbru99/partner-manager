<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerManagerDiary extends Model
{
    protected $table = 'b0965_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'entry_body', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime'];
}
