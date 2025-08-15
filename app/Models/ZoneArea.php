<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
class ZoneArea extends BaseModel
{
    use HasFactory;

    public function zone()
    {
        return $this->hasOne('App\Models\Zone','_id', 'zone_id')->select('*');
    }
}