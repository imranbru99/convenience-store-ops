<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenienceStoreOpsSupply extends Model
{
    protected $table = 'b0890_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'warehouse_name', 'currency_code', 'lead_days', 'next_delivery'];

    protected $casts = ['quality_ok' => 'boolean', 'next_delivery' => 'date'];
}
