<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Shipment extends BaseModel
{
    use HasFactory;

    // protected $fillable = ['buyer_name','phone_number','phone_alt','email','bill_address_line_1','bill_address_line_2','bill_pincode','bill_city','bill_state','bill_country','bill_ship_same','ship_address_line_1','ship_address_line_2','ship_pincode','ship_city','ship_state','ship_country','hyperlocal_shipment','location'];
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
    public function Pickup()
    {

        return $this->hasOne(PickupAddress::class, '_id', 'pickup_address_id');
    }

    public function Rto()
    {
        return $this->hasOne(PickupAddress::class, '_id', 'rto_address_id');
    }


    public function b2b()
    {
        return $this->hasOne('App\Models\B2BShipment', '_id', 'b2b_id')->select('*');
    }


    public function outlet()
    {
        return $this->hasOne(Outlet::class, '_id', 'outlet_id');
    }

    public function Franchisee(){
        return $this->hasOne(User::class,'_id','franchisee_id');
    }
    public function user()
    {
        return $this->hasOne('App\Models\User', '_id', 'retailer_id');
    }

    public function Api()
    {

        return $this->hasOne(ApiList::class, '_id', 'carrier_id');
    }
}
