<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvenienceStoreOpsParty extends Model
{
    protected $table = 'b0890_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'since_on', 'reference_code', 'owner_name'];

    protected $casts = ['since_on' => 'date'];
}
