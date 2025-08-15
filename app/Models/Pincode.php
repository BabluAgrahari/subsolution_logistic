<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pincode extends BaseModel
{
    use HasFactory;

    public function city()
    {

        return $this->hasOne('App\Models\City', '_id', 'city_id');
    }

    public function State()
    {

        return $this->hasOne('App\Models\State', '_id', 'state_id');
    }
}
