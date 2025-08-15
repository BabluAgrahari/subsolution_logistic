<?php

namespace App\Http\validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;


class PincodeValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
         return [
            'city_id'     => 'required',
            'pincode'     => 'required',
            'is_oda'     => 'required',
            'hill_status'     => 'required',
        ];
    }

    public function messages()
    {
        return [
         
            'city_id.required'                        => 'City field is Required.',
            'pincode.required'                        => 'Pincode field is Required.',
            'is_oda.required'                        => 'O.D.A field is Required.',
            'hill_status.required'                        => 'Hill Status field is Required.',

        ];
    }



    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }

}
