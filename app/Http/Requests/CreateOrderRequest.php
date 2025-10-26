<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Support\Http\ApiResponse;

class CreateOrderRequest extends FormRequest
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
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.price' => 'required|numeric|min:0.01',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ];
    }
    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'items.required' => __('messages.order_validation.items_required'),
            'items.array' => __('messages.order_validation.items_array'),
            'items.min' => __('messages.order_validation.items_min'),
            'items.*.product_name.required' => __('messages.order_validation.product_name_required'),
            'items.*.product_name.string' => __('messages.order_validation.product_name_string'),
            'items.*.product_name.max' => __('messages.order_validation.product_name_max'),
            'items.*.price.required' => __('messages.order_validation.price_required'),
            'items.*.price.numeric' => __('messages.order_validation.price_numeric'),
            'items.*.price.min' => __('messages.order_validation.price_min'),
            'items.*.quantity.required' => __('messages.order_validation.quantity_required'),
            'items.*.quantity.integer' => __('messages.order_validation.quantity_integer'),
            'items.*.quantity.min' => __('messages.order_validation.quantity_min'),
            'notes.string' => __('messages.order_validation.notes_string'),
            'notes.max' => __('messages.order_validation.notes_max'),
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
