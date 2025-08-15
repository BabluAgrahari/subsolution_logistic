<?php

namespace App\Http\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class AddressValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {

        return [
            'warehouse_location'   => 'required|unique:pickup_addressess',
            'address_1' => 'required',
            'pincode'   => 'required|numeric|digits:6',
            'city'      => 'required',
            'state'     => 'required',
            'country'   => 'required',
            'email'     => 'required|email',
            'phone'     => 'required|numeric|not_in:0|digits:10',
            'name'      => 'required|unique:pickup_addressess,name',
            'status'    => 'required'

        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }
}
