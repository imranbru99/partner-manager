<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerManagerCash extends Model
{
    protected $table = 'b0965_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'money_state', 'late_fee', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
