<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Ticket extends BaseModel
{
    use HasFactory;

    public function scopeUserAccess($query)
    {
        if (Auth::user()->isRetailer()) {
            $query->where('retailer_id',Auth::user()->_id);
        }elseif(Auth::user()->isFranchisee()){
            $query->where('franchisee_id',Auth::user()->_id);
        }
    }

    public function User(){
        return $this->hasOne(User::class,'_id','retailer_id');
    }
    public function Outlet()
    {

        return $this->hasOne(Outlet::class, '_id', 'outlet_id');
    }

    public function Shipment()
    {
        return $this->hasOne(Shipment::class, '_id', 'shipment_id');
    }

    public function ReplyMessage()
    {
        return $this->hasMany(TicketReplyMessage::class, 'ticket_id', '_id');
    }
}
