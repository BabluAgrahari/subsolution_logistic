<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Outlet;
use App\Models\Zone;

class Charges extends BaseModel
{
    use HasFactory;
    public function apies(){
        return $this->hasOne(Outlet::class,'_id','outlet_id');
    }

    // public function FronZone(){
    //     return $this->hasOne(Zone::class,'_id','from_zone_id');
    // }

    // public function ToZone(){
    //     return $this->hasOne(Zone::class,'_id','to_zone_id');
    // }

    public function FronZone(){
        return $this->hasOne(CourierZone::class,'_id','from_zone_id');
    }

    public function ToZone(){
        return $this->hasOne(CourierZone::class,'_id','to_zone_id');
    }
}
