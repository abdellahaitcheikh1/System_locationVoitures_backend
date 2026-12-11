<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class profilvalidated extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required|unique:profils',
            'email'=>'required|email|unique:profils',
            'password'=>'required|min:2|max:15',

        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'name is obligation',
            'name.unique' => 'This name is taken using another name',
            'email.required' => 'It is not possible to create an account without an email',
            'email.unique' => 'You cannot use this email',

        ];
    }
}
