<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ZoneArea;
use App\Http\Validation\Api\WarehouseValidation;
use Illuminate\Support\Facades\Auth;
use App\Models\PickupAddress;
use Exception;
use App\Models\ApiList;
use Illuminate\Http\Request;
// use Tymon\JWTAuth\JWTAuth;

class CarrierListController extends Controller
{

    public function index()
    {
        $apis = ApiList::userAccess()->where('status', 1)->get()->map(function ($record) {
            return [
                'id' => $record->_id,
                'name' => strtolower($record->name),
                'label' => strtolower(str_replace('_', ' ', $record->name))
            ];
        });

        if ($apis->isEmpty())
            return $this->notFoundRes();

        return $this->recordsRes($apis);
    }
}
