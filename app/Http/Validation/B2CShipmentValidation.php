<?php

namespace App\Http\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class B2CShipmentValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $rules = [

            'invoices.*.invoice_no'       => 'required|regex:/^[^&\\%#;]+$/',
            'invoices.*.invoice_amount'   => 'required|numeric|not_in:0',
            'invoices.*.invoice_date'     => 'required|regex:/^[^&\\%#;]+$/',
            // 'dimensions.*.box'            => 'nullable|numeric|not_in:0',
            // 'dimensions.*.length'         => 'required|numeric|not_in:0',
            // 'dimensions.*.height'         => 'required|numeric|not_in:0',
            // 'dimensions.*.width'          => 'required|numeric|not_in:0',
            'parcel_weight'               => 'required|numeric|not_in:0',
            // 'dimensions.*.total_weight_wc'=> 'required',
            'delivery.name'               => 'required|string|min:2|max:100|regex:/^[a-zA-Z0-9\s]+$/',
            'delivery.phone'              => 'required|numeric|not_in:0|digits:10',
            'delivery.alternate_phone'    => 'nullable|numeric|not_in:0|digits:10',
            'delivery.email'              => 'nullable|email',
            'delivery.address'            => 'required',
            'delivery.landmark'           => 'nullable',
            'delivery.pincode'            => 'required|numeric|not_in:0|digits:6',
            'delivery.area'               => 'required',
            'delivery.city'               => 'required',
            'delivery.state'              => 'required',
            'product_description'         => 'required',
            'risk_type'                   => 'nullable',
            'pickup_address_id'           => 'required',
        ];

        if ($request->_method != 'PUT') {
            $rules['ref_no'] = 'required|numeric|unique:shipments,ref_no';
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'invoices.*.invoice_no.required'                => 'Invoice field is Required.',
            'invoices.*.invoice_amount.required'            => 'Invoice Amount field is Required.',
             'invoices.*.invoice_amount.not_in'            => 'Invoice Amount Should not be zero.',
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
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }
}
