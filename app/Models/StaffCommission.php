<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class StaffCommission extends BaseModel
{
    use HasFactory;

    public function scopeUserAccess($query)
    {
        if (Auth::user()->isStaff()) {
            $staff_id = Auth::user()->_id ?? array();
            $query->where('staff_id', $staff_id);
        }
    }
    public function Shipment()
    {
        return $this->hasOne(Shipment::class, '_id', 'shipment_id');
    }

    public function OutletName()
    {
        return $this->belongsTo('App\Models\Outlet', 'outlet_id', '_id')->select('outlet_name');
    }


    public function Staff()
    {
        return $this->hasOne(User::class, '_id', 'staff_id')->select('name');
    }
}
