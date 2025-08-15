<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class TransferHistory extends BaseModel
{
    use HasFactory;


    public function scopeUserAccess($query)
    {
        if (Auth::user()->role == 'staff') {
            $outletIds = Auth::user()->outlet_ids ?? array();
            $query->whereIn('outlet_id', $outletIds);
        } elseif (Auth::user()->isFranchisee()) {
            $query->where('franchisee_id', Auth::user()->_id);
        }
    }

    public function scopeAllCount($query)
    {

        return $query->where('retailer_id', Auth::user()->_id)->count();
    }

    public function scopeLikeColumn($query, $val)
    {

        $query->where('retailer_id', '=', Auth::user()->_id);
        $query->where('receiver_name', 'like', "%$val%");
        $query->where('amount', 'like', "%$val%");
        $query->where('status', 'like', "%$val%");
        return $query->count();
    }

    public function scopeGetResult($query, $val)
    {

        $query->where('retailer_id', '=', Auth::user()->_id);
        $query->where('receiver_name', 'like', "%$val%");
        $query->where('amount', 'like', "%$val%");
        $query->where('status', 'like', "%$val%");
        return $query->get();
    }


    public function RetailerName()
    {

        return $this->belongsTo('App\Models\User', 'retailer_id', '_id')->select('name');
    }

    public function OutletName()
    {
        return $this->belongsTo('App\Models\Outlet', 'outlet_id', '_id')->select('outlet_name');
    }

    public function Shipment()
    {
        return $this->hasOne('App\Models\Shipment', '_id', 'shipment_id')->select('lrn', 'ref_no','final_weight','old_weight','differance_weight');
    }
}
