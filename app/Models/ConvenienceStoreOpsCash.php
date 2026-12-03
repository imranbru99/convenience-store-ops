<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenienceStoreOpsCash extends Model
{
    protected $table = 'b0890_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'net_amount', 'paid_amount', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
