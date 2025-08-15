<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Outlet extends BaseModel
{
    use HasFactory;


    public function scopeUserAccess($query)
    {
        if (Auth::user()->role == 'staff') {
            $outletIds = Auth::user()->outlet_ids ?? array();
            $query->whereIn('_id', $outletIds);
        } elseif (Auth::user()->isFranchisee()) {
            $query->where('franchisee_id', Auth::user()->_id);
        }
    }
    public function scopeAllCount($query)
    {

        if (Auth::user()->role == 'distributor') {
            $query->where('user_id', Auth::user()->_id);
        }
        return $query->count();
    }

    public function scopeLikeColumn($query, $val)
    {

        if (Auth::user()->role == 'distributor') {

            $query->where('user_id', Auth::user()->_id);
        }
        $query->where('retailer_name', 'like', "%$val%");
        $query->orWhere('mobile_no', 'like', "%$val%");
        $query->orWhere('outlet_name', 'like', "%$val%");
        $query->orWhere('state', 'like', "%$val%");
        $query->orWhere('mobile_no', 'like', "%$val%");
        return $query->count();
    }

    public function scopeGetResult($query, $val)
    {
        if (Auth::user()->role == 'distributor') {
            $query->where('user_id', Auth::user()->_id);
        }
        $query->where('retailer_name', 'like', "%$val%");
        $query->orWhere('mobile_no', 'like', "%$val%");
        $query->orWhere('outlet_name', 'like', "%$val%");
        $query->orWhere('state', 'like', "%$val%");
        $query->orWhere('mobile_no', 'like', "%$val%");
        return $query->get();
    }


    public function ApiCharges()
    {
        return $this->hasMany(Charges::class, 'outlet_id', '_id')->where('type', 'weight');
    }
    public function Apies()
    {
        return $this->hasMany(Charges::class, 'outlet_id', '_id');
    }

    public function Charges()
    {
        return $this->hasMany(Charges::class, 'outlet_id', '_id');
    }
}
