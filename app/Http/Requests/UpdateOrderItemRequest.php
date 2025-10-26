<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Support\Http\ApiResponse;
use App\Models\OrderItem;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class UpdateOrderItemRequest extends FormRequest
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
            'product_name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0.01',
            'quantity' => 'sometimes|integer|min:1',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'product_name.string' => __('messages.order_validation.product_name_string'),
            'product_name.max' => __('messages.order_validation.product_name_max'),
            'price.numeric' => __('messages.order_validation.price_numeric'),
            'price.min' => __('messages.order_validation.price_min'),
            'quantity.integer' => __('messages.order_validation.quantity_integer'),
            'quantity.min' => __('messages.order_validation.quantity_min'),
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            ApiResponse::validationError(
                $validator->errors(),
                __('messages.validation_failed')
            )
        );
    }
}