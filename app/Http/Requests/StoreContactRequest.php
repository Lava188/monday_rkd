<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fullName' => 'required|string|max:255',
            'phone' => 'required|string|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',
            'email' => 'nullable|email|max:255',
            'company' => 'required|string|max:255',
            'size' => 'nullable|in:1-20,21-50,51-200,201-500,500+',
            'role' => 'nullable|in:ceo,manager,pmo,it,hr,other',
            'message' => 'nullable|string|max:5000',
            'recaptcha_token' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fullName.required' => 'Vui lòng nhập họ và tên.',
            'fullName.max' => 'Họ và tên không được vượt quá 255 ký tự.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại không hợp lệ.',
            'email.email' => 'Email không hợp lệ.',
            'company.required' => 'Vui lòng nhập tên công ty.',
            'size.in' => 'Quy mô nhân sự không hợp lệ.',
            'role.in' => 'Vị trí công việc không hợp lệ.',
            'message.max' => 'Lời nhắn không được vượt quá 5000 ký tự.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'fullName' => 'Họ và tên',
            'phone' => 'Số điện thoại',
            'email' => 'Email',
            'company' => 'Công ty',
            'size' => 'Quy mô',
            'role' => 'Vị trí',
            'message' => 'Lời nhắn',
        ];
    }
}
