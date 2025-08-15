<?php

namespace App\Http\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class FranchiseeValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {

        $rules =  [
            'name'            => 'required|string',
            'mobile_no'       => 'required|numeric|digits:10',
            'gender'          => 'required|string',
            'franchisee_name' => 'required|string',
            'franchisee_email' => 'required|email|string',
            'address'         => 'nullable|string',
            'city'            => 'required|string',
            'state'           => 'required|string',
            'status'          => 'required|in:0,1',
            'gst_no'          => 'required|string',
            'pan_no'          => 'required|string',
            'pincode'         => 'required|numeric|digits:6',
            'profile'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'fav_icon'        => 'nullable|image|max:5120',
            'holder_name'     => 'nullable|stirng',
            'account_no'      => 'nullable|string',
            'bank_name'       => 'nullable|string',
            'ifsc_code'       => 'nullable|string'
        ];


        if (!empty($request->password)) {
            $rules['password'] = 'required|min:6|max:16';
            $rules['email']    = 'required|email|max:50|unique:users,email';
            $rules['domain']   = 'required|url|string|unique:franchisees,domain';
            $rules['logo']     = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120';
        } else {
            $rules['email']  = 'required|email|max:50';
            $rules['domain'] = 'required|url|string';
            $rules['logo']   = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120';
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'mobile_no' => 'Mobile No',
            'gender' => 'Gender',
            'city' => 'City',
            'domain' => 'Domain',
            'email' => 'Email',
            'franchisee_email' => 'Franchisee Email',
            'franchisee_name' => 'Franchisee Name',
            'password' => 'Password',
            'pincode' => 'Pincode',
            'state' => 'State',
            'profile' => 'Profile',
            'fav_icon' => 'Fav Icon',
            'gst_no' => 'GST No',
            'pan_no' => 'Pan No'
        ];
    }

    // public function messages()
    // {
    //     return [];
    // }

    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }
}
