<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ApiList extends BaseModel
{
    use HasFactory;


    public function scopeUserAccess($query)
    {
        if (Auth::user()->isRetailer()) {
            $query->where('retailer_ids', 'all', [Auth::user()->_id]);
        } elseif (Auth::user()->isStaff()) {

            $outlet_ids = Auth::user()->outlet_ids ?? array();
            $users = User::whereIn('outlet_id', $outlet_ids)->get();
            $retailer_ids = [];

            foreach ($users as $user) {
                $retailer_ids[] = $user->_id;
            }

            foreach ($retailer_ids as $key => $id) {
                if ($key == 0) {
                    $query->where('retailer_ids', 'all', [$id]);
                } else {
                    $query->orWhere('retailer_ids', 'all', [$id]);
                }
            }
        } elseif (Auth::user()->isFranchisee()) {
            $query->where('franchisee_id', Auth::user()->franchisee_id)->orWhere('franchisee_ids', 'all', [Auth::user()->franchisee_id]);
        }
    }

    public function Packages()
    {
        return $this->hasMany(Package::class, 'api_id', '_id');
    }
}
