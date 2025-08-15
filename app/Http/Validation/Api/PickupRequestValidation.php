<?php

namespace App\Http\Validation\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Traits\Response;

class PickupRequestValidation extends FormRequest
{

    use Response;
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $rules = [
            'warehouse_id'                  => 'required',
            'pickup_date'                   => 'required|date_format:Y-m-d',
            'pickup_time'                   => 'required|in:14:00-18:00,18:00-21:00,06:00-10:00,10:00-14:00',
            'carrier_id'                    => 'required|string',
            'expected_packages'             => 'required|numeric',
            'weight'                        => 'required|numeric'
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'pickup_time.in'  => 'Pickup Time should be any of thease [`14:00-18:00`,`18:00-21:00`,`06:00-10:00`,`10:00-14:00`]',
        ];
    }



    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException($this->validationRes($validator->errors()));
    }
}
