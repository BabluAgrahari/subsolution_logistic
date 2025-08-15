<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;



class PickupAddress extends BaseModel
{

    use HasFactory;

    public function scopeUserAccess($query)
    {

        if (Auth::user()->isRetailer()) {
            $query->where('retailer_id', Auth::user()->_id);
        } elseif (Auth::user()->isStaff()) {
            $query->whereIn('outlet_id', Auth::user()->outlet_ids);
        }
    }

}

