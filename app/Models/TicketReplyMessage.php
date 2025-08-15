<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketReplyMessage extends BaseModel
{
    use HasFactory;


    public function User()
    {
        return $this->hasOne(User::class, '_id', 'user_id');
    }
    public function Outlet()
    {
        return $this->hasOne(Outlet::class, '_id', 'outlet_id');
    }

    public function Shipment()
    {
        return $this->hasOne(Shipment::class, '_id', 'shipment_id');
    }
}
