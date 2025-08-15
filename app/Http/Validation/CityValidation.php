<?php

namespace App\Http\validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;


class CityValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
         return [
            'state_id'     => 'required',
            'city'     => 'required',
        ];
    }

    public function messages()
    {
        return [
         
            'state_id.required'                        => 'State field is Required.',
            'city.required'                        => 'City field is Required.',

        ];
    }



    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }

}
