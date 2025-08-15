<?php

namespace App\Http\Validation\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Traits\Response;

class CalculatorValidation extends FormRequest
{

    use Response;
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $rules = [
            'from_pincode'          => 'required|digits:6|numeric',
            'to_pincode'            => 'required|digits:6|numeric',
            'risk_type'             => 'required|string|in:owner_risk,carrier_risk',
            'payment_mode'          => 'required|string|in:prepaid,cod',
            'invoices.*.invoice_amount' => 'nullable|numeric',
            'dimensions.*.type'     => 'required|in:cm,inch',
            'dimensions.*.box'      => 'required|numeric',
            'dimensions.*.length'   => 'required|numeric',
            'dimensions.*.height'   => 'required|numeric',
            'dimensions.*.width'    => 'required|numeric'
        ];
        if ($request->payment_mode == 'cod') {
            $rules['cod_amount'] = 'required|numeric';
        }

        return $rules;
    }

    public function messages()
    {
        return [];
    }



    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException($this->validationRes($validator->errors()));
    }
}

