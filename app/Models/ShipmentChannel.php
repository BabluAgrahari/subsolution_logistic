<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShipmentChannel extends BaseModel
{
    use HasFactory;

    public function outlet()
    {
        return $this->hasOne(Outlet::class, '_id', 'outlet_id');
    }
}