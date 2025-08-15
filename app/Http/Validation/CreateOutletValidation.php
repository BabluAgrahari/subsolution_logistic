<?php

namespace App\Http\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;

class CreateOutletValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            // 'outlet_type'        => 'required|string|max:30',
            // 'incorporation_date' => 'required',
            // 'outlet_name'        => 'required|string|min:2',

            'outlet_name'        => 'required|string|min:2|max:200',
            'outlet_state'       => 'required',
            'outlet_city'        => 'required',
            'outlet_pincode'     => 'required|numeric|not_in:0|digits:6',
            'outlet_address'     => 'required',
            'gst_no'             => 'required_without:outlet_pan|string|nullable',
            'outlet_pan'         => 'required_without:gst_no|string|nullable',
            'account_status'     => 'required',

            'aadhar_no'          => 'required',
            'pancard'            => 'required',
            'retailer_name'      => 'required|string|min:2|max:100',
            'mobile_no'          => 'required|numeric|unique:outlets|not_in:0|digits:10',
            'alternate_number'   => 'nullable|numeric|not_in:0|digits:10',
            'state'              => 'required|string:min:2|max:100',
            'city'               => 'required|string|min:2|max:100',
            'pincode'            => 'required|numeric|digits:6',
            'email'              => 'required|email|unique:users|min:2|max:200',
            'gender'             => 'required|min:2|max:50',
            'password'           => 'required|max:16|min:4',
            'date_of_birth'      => 'required',
            'permanent_address'  => 'required',
            // 'id_proff'           => 'required',
            // 'address_proff'      => 'required',
            'aadhar_verified'       => 'required|in:1',

            'min_cod_charge'     => 'nullable|numeric',
            'cod_charge_per'     => 'nullable|numeric',
            // 'fov_charge_per'     => 'required |numeric',
            'fsc_charge'         => 'nullable|numeric',

        ];

        if (!empty($request->pancard))
            $rules['pancard_verified']      = 'required|in:1';

        if (!empty($request->gst_no))
            $rules['gst_verified']          = 'required|in:1';

        if (!empty($request->business_pan))
            $rules['outlet_pan_verified'] = 'required|in:1';

        return $rules;
    }
    public function messages()
    {
        return [
            'retailer_name.required' => 'Retailer Name field is Required.',
            'retailer_name.string' => 'Retailer Name should be string.',
            'retailer_name.max' => 'Retailer Name should not be maximum 100 Character.',
            'mobile_no.required' => 'Mobile Number field is Required.',
            'outlet_name.required'    => 'The name field is required.',
            'outlet_name.min'         => 'The name must be at least 2 characters.',
            'outlet_name.max'         => 'The name may not be greater than 200 characters.',

            'outlet_address.required' => 'The address field is required.',
            'outlet_address.min'      => 'The address must be at least 2 characters.',
            'outlet_address.max'      => 'The address may not be greater than 1000 characters.',

            'outlet_state.required'   => 'The state field is required.',
            'outlet_state.min'       => 'The state must be at least 2 characters.',
            'outlet_state.max'       => 'The state may not be greater than 100 characters.',

            'outlet_city.required'    => 'The city field is required.',
            'outlet_city.min'         => 'The city must be at least 2 characters.',
            'outlet_city.max'         => 'The city may not be greater than 100 characters.',

            'outlet_pincode.required' => 'The pincode field is required.',
            'outlet_pincode.numeric'  => 'The pincode must be a number.',
            'outlet_pincode.digits'   => 'The pincode must be 6 digits.',

            'gst_no.required_without' => 'The GST number field is required when PAN is not provided.',
            'outlet_pan.required_without' => 'The PAN field is required when GST number is not provided.',

            'gst_verified.required'   => 'The GST verification field is required.',
            'gst_verified.in'         => 'The GST verification must be verified.',

            'outlet_pan_verified.required' => 'The PAN verification field is required.',
            'outlet_pan_verified.in'       => 'The PAN verification must be verified.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }
}
