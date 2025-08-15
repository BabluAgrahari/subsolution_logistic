<?php

namespace App\Http\validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;


class StateValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
         return [
            'state'     => 'required',
        ];
    }

    public function messages()
    {
        return [
         
            'state.required'                        => 'State field is Required.',

        ];
    }



    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }

}
