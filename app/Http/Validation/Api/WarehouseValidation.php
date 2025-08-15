<?php

namespace App\Http\Validation\Api;

use App\Traits\Response;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class WarehouseValidation extends FormRequest
{

    use Response;
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {

        return [
            'warehouse_name'   => 'required|unique:pickup_addressess,warehouse_location',
            'address'          => 'required|string',
            'pincode'          => 'required|numeric|digits:6',
            'city'             => 'required|string',
            'state'            => 'required|string',
            'country'          => 'required|string',
            'email'            => 'required|email',
            'phone'            => 'required|numeric|not_in:0|digits:10',
            'name'             => 'required|unique:pickup_addressess,name',
            'gst'              => 'nullable|string',
            'carrier_id'       => 'required|string',
            'area'             => 'nullable|string',

        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException($this->validationRes($validator->errors()));
    }
}
