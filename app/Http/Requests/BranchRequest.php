<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BranchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'          => 'required|max:150',
            'logo',
            'address'       => 'required|max:150',
            'city'          => 'required|max:150',
            'state'         => 'required|max:150',
            'zip_code'      => 'required|max:15',
            'brand_id'      => 'required',
            'company_id'    => 'required',
        ];
    }
}
