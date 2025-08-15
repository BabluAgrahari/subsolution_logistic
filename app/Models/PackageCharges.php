<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Outlet;
use App\Models\Zone;
use App\Models\State;
use App\Models\City;

class PackageCharges extends BaseModel
{
    use HasFactory;
    // public function apies(){
    //     return $this->hasOne(Outlet::class,'_id','outlet_id');
    // }

    public function FromZone()
    {
        return $this->hasOne(CourierZone::class, '_id', 'from_zone_id');
    }

    public function ToZone()
    {
        return $this->hasOne(CourierZone::class, '_id', 'to_zone_id');
    }

    public function state()
    {
        return $this->hasOne(State::class, '_id', 'state_id');
    }

    public function Api()
    {
        return $this->hasOne(ApiList::class, '_id', 'api_id');
    }


    public function Package()
    {
        return $this->hasOne(Package::class, '_id', 'package_id');
    }
    // public function city(){
    //     return $this->hasMany(City::class,'city_id','_id');
    // }
}
