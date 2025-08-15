<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ShipmentBillPaymentHistory extends BaseModel
{
    use HasFactory;
    protected $guarded = [];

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
    public function Bill()
    {
        return $this->hasOne(ShipmentBill::class, '_id', 'bill_id');
    }
}
