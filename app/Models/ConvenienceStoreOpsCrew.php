<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenienceStoreOpsCrew extends Model
{
    protected $table = 'b0890_crew';

    protected $fillable = ['phone_no', 'station_name', 'skill_name', 'review_on', 'crew_note', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
