<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9\-\+\s\(\)]+$/'],
            'payment_method' => ['required', 'in:cod,vnpay'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address.required' => 'Vui lòng nhập địa chỉ nhận hàng.',
            'shipping_address.max' => 'Địa chỉ nhận hàng không được vượt quá 500 ký tự.',
            'shipping_phone.required' => 'Vui lòng nhập số điện thoại nhận hàng.',
            'shipping_phone.regex' => 'Số điện thoại không đúng định dạng hợp lệ.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán được chọn không hợp lệ.',
        ];
    }
}
