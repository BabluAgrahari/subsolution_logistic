<?php

namespace App\Http\Validation\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Traits\Response;

class RegisterValidation extends FormRequest
{

    use Response;
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $rules = [
            // 'outlet_name'           => 'required|string|min:2|max:200',
            // 'outlet_address'        => 'required|string|min:2|max:1000',
            // 'outlet_state'                 => 'required|string:min:2|max:100',
            // 'outlet_city'                  => 'required|string|min:2|max:100',
            // 'outlet_pincode'               => 'required|numeric|digits:6',
            // 'gst_no'                => 'required_without:outlet_pan|string|nullable',
            // 'outlet_pan'          => 'required_without:gst_no|string|nullable',

            // 'outlet_id'             => 'required',
            'retailer_name'         => 'required|string|min:2|max:200',
            'mobile_no'             => 'required|digits:10|numeric|unique:users,mobile_number',
            'email'                 => 'required|email|string|unique:users,email',
            'gender'                => 'required|string|in:male,female,other',
            'date_of_birth'         => 'nullable|date_format:Y-m-d',
            // 'password'              => 'required|string|min:6|max:16',
            'state'                 => 'required|string:min:2|max:200',
            'city'                  => 'required|string|min:2|max:200',
            'pincode'               => 'required|numeric|digits:6',
            'permanent_address'     => 'nullable|max:1000|string',
            'pancard'               => 'required',
            'aadhar_no'             => 'required',
            'logo'                  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',

            'aadhar_verified'       => 'required|in:1'
        ];

        // if (!empty($request->gst_no))
        //     $rules['gst_verified']          = 'required|in:1';

        // if (!empty($request->business_pan))
        //     $rules['outlet_pan_verified'] = 'required|in:1';

        if (!empty($request->pancard))
            $rules['pancard_verified']      = 'required|in:1';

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
