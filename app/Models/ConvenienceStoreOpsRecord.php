<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenienceStoreOpsRecord extends Model
{
    protected $table = 'b0890_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'reference_code', 'window_end', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime'];
}
