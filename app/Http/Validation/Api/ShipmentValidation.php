<?php

namespace App\Http\Validation\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Traits\Response;

class ShipmentValidation extends FormRequest
{

    use Response;
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $rules = [
            'ref_no'                        => 'required',
            'invoices.*.invoice_no'         => 'required|regex:/^[^&\\%#;]+$/',
            'invoices.*.invoice_amount'     => 'required|numeric',
            'invoices.*.invoice_attachment' => 'nullable|max:2048',
            'invoices.*.invoice_date'       => 'required|date_format:Y-m-d|regex:/^[^&\\%#;]+$/',
            'invoices.*.eway_bill_no'       => 'nullable|string',

            'dimensions.*.type'             => 'required|string|in:cm,inch',
            'dimensions.*.box'              => 'nullable|numeric|not_in:0',
            'dimensions.*.length'           => 'required|numeric|not_in:0',
            'dimensions.*.height'           => 'required|numeric|not_in:0',
            'dimensions.*.width'            => 'required|numeric|not_in:0',

            // 'dimensions.*.total_weight_wc'  => 'required',
            'delivery.name'                 => 'required|string|min:2|max:100|regex:/^[a-zA-Z0-9\s]+$/',
            'delivery.phone'                => 'required|numeric|not_in:0|digits:10',
            'delivery.email'                => 'nullable|string|email',
            'delivery.address'              => 'required|string|min:2|max:1000',
            'delivery.landmark'             => 'nullable|string',
            'delivery.pincode'              => 'required|numeric|not_in:0|digits:6',
            'delivery.area'                 => 'required|string|min:2|max:1000',
            'delivery.city'                 => 'required|string|max:500',
            'delivery.state'                => 'required|string|max:500',

            'product_description'           => 'required|string|min:2|max:5000',
            'risk_type'                     => 'nullable|string|in:owner_risk,carrier_risk',
            'warehouse_id'                  => 'required|string',
            'payment_mode'                  => 'required|string|in:cod,prepaid',
            'carrier_id'                    => 'required|string',
            'carrier_type'                  => 'nullable|string|in:normal,critical,tdd',
            'is_oda'                        => 'required|boolean',
            'parcel_weight'                 => 'required|numeric',
        ];

        if ($request->payment_mode == 'cod')
            $rules['cod_amount'] = 'required|numeric';

        return $rules;
    }

    public function messages()
    {
        return [
            'carrier_type.in'                               => 'Carrier Type should be normal/critical,tdd',
            'risk_type.in'                                  => 'Risk Type should be owner_risk/carrier_risk',
            'payment_mode.in'                               => 'Risk Type should be cod/prepaid',
            'invoices.*.invoice_no.required'                => 'Invoice field is Required.',
            'invoices.*.invoice_amount.required'            => 'Invoice Amount field is Required.',
            'invoices.*.invoice_date.required'              => 'Invoice Date field is Required.',
            'dimensions.*.type.required'                    => 'Type field is Required.',
            'dimensions.*.box.required'                     => 'Box field is Required.',
            'dimensions.*.box_weight.required'              => 'Box Weight field is Required.',
            'dimensions.*.length.required'                  => 'Length field is Required.',
            'dimensions.*.height.required'                  => 'Height field is Required.',
            'dimensions.*.width.required'                   => 'Width field is Required.',
            'dimensions.*.total_weight_wc.required'         => 'Total Weight WC field is Required.',
            'delivery.name.required'                        => 'Name field is Required.',
            'delivery.name.regex'                           => 'The Name should not contain special characters except space.',
            'delivery.email.email'                          => 'Please enter valid email.',
            'delivery.phone.required'                       => 'Phone field is Required.',
            'delivery.phone.numeric'                        => 'Phone No should be Numeric.',
            'delivery.phone.not_in'                         => 'Please enter valid Phone No.',
            'delivery.phone.digits'                         => 'Phone No. Must be 10 digits.',
            'delivery.address.required'                     => 'Address field is Required.',
            'delivery.pincode.required'                     => 'Pincode field is Required.',
            'delivery.area.required'                        => 'Area field is Required.',
            'delivery.city.required'                        => 'City field is Required.',
            'delivery.sate.required'                        => 'State field is Required.',
            'parcel_value.required'                         => 'Parcel Value field is Required.',
            'name.string'                                   => 'Name should be string.',
            'name.max'                                      => 'Name should not be maximum 30 Character.',
            'product_description.required'                  => 'Product Description field is Required.',
            'email.email'                                   => 'Please enter valid Email.',
            'email.max'                                     => 'Email should not be maximum 30 Character.',
            'risk_type.required'                            => 'Plese Select Type This fild  is Required.',
            'profile_image.mimes'                           => 'Profile Pic must be a file of type: png, jpg, jpeg.',
            'profile_image.max'                             => 'Profile Pic should not be more than 2 MB.',
            'pickup_address_id.required'                    => 'Please Select Pickup Address.'

        ];
    }



    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException($this->validationRes($validator->errors()));
    }
}
