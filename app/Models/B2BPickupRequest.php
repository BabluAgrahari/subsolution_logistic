<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Auth;



class B2BPickupRequest extends BaseModel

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

    public function Warehouse(){

        return $this->hasOne(PickupAddress::class,'_id','warehouse_id');
    }

}

