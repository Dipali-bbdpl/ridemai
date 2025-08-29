<?php

namespace Modules\Company\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CompanyStoreUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
{
    return [
         'full_name' => 'required|string|max:255', // ✅ Changed
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'business_address' => 'nullable|string|max:255',
        'tin_number' => 'nullable|string|max:100',
        'contact_person_name' => 'nullable|string|max:100',
        'fleet_type' => 'required|in:taxi,lh_vehicle,both',
        'other_documents' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',

        // Password fields
        'password' => 'nullable|min:6|same:confirm_password',
        'confirm_password' => 'nullable|min:6',
    ];
}


    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check();
    }
}
