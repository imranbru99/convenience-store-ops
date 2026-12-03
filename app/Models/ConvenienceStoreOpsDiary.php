<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenienceStoreOpsDiary extends Model
{
    protected $table = 'b0890_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'next_step', 'diary_note', 'follow_up_on', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'follow_up_on' => 'date'];
}
