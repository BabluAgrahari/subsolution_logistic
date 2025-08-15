<?php

namespace App\Http\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class TicketValidation extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $rules =  [
            'awb'       => 'required',
            'cc_mail'            => 'required',
            'issue_type'         => 'required',
            'message'            => 'required|max:5000',
            'attachment'         => 'nullable|file|max:5120'
        ];
        if ($request->sub_issue_type != 'Request weight re-QC/weight dispute') {
            $rules['sub_issue_type'] = 'required';
        }

        return $rules;
    }
    protected function failedValidation(Validator $validator)
    {
        // throw new HttpResponseException();
        throw new HttpResponseException(response(json_encode(array('validation' => $validator->errors()))));
    }
}
