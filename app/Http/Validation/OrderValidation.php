<?php

namespace App\Http\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class OrderValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {

        return [
            'buyer_name'   => 'required',
            'phone' => 'required|numeric|digits:10',
            'billing_address.pincode'=>'required|numeric|digits:6',
            'billing_address.city'=>'required',
            'billing_address.state'=>'required',
            'billing_address.country'=>'required',
            'billing_address.address_1'=>'required',

            // 'products.*.name'=>'required|string',
            // 'products.*.sku'=>'required',
            // 'products.*.qty'=>'required|numeric',
            // 'products.*.unit_price'=>'required',
            // 'products.*.weight'=>"required|numeric"
            // 'bill_address_2' => 'required',
            // 'bill_city' => 'required',
            // 'bill_country' => 'required',
            // 'order_channel' => 'required',
            // 'order_type' => 'required',
            // 'order_tag' => 'required',
            // 'bill_state' => 'required',
            // 'amount'    => 'required',
            'total_amount' => 'required|numeric',
            'total_weight' => 'required|numeric',
            'payment_type' => 'required',
            // 'pickup_address_id' => 'required'
        ];

    }

    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }
}
