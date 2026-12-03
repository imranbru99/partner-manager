<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerManagerSupply extends Model
{
    protected $table = 'b0965_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
