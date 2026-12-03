<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerManagerRecord extends Model
{
    protected $table = 'b0965_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'reference_code', 'location_name', 'window_end'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'window_end' => 'datetime'];
}
