<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class ShipmentBill extends BaseModel
{
    use HasFactory;


    public function scopeUserAccess($query)
    {
        if (Auth::user()->isRetailer()) {
            $query->where('retailer_id', Auth::user()->_id);
        } elseif (Auth::user()->isStaff()) {
            $outlet_ids = Auth::user()->outlet_ids ?? array();
            $query->whereIn('outlet_id', $outlet_ids);
        } elseif (Auth::user()->isFranchisee()) {
            $query->where('franchisee_id', Auth::user()->_id);
        }
    }

    public function Outlet()
    {

        return $this->hasOne(Outlet::class, '_id', 'outlet_id');
    }
}
