<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerManagerCrew extends Model
{
    protected $table = 'b0965_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'skill_name', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
