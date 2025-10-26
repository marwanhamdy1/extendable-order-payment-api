<?php

return [
    // General messages
    'welcome' => 'Welcome',
    'success' => 'Operation completed successfully',
    'error' => 'An error occurred',
    'created' => 'Resource created successfully',
    'updated' => 'Resource updated successfully',
    'deleted' => 'Resource deleted successfully',
    'not_found' => 'Resource not found',
    'unauthorized' => 'Unauthorized access',
    'unauthenticated' => 'Unauthenticated.',
    'forbidden' => 'You do not have permission to perform this action.',
    'validation_failed' => 'Validation failed',
    'server_error' => 'Internal server error',
    'conflict' => 'Resource conflict',
    'too_many_requests' => 'Too many requests',

    // Authentication messages
    'token_expired' => 'Token has expired.',
    'token_invalid' => 'Token is invalid.',
    'token_absent' => 'Token is missing.',
    'login_success' => 'Login successful',
    'login_failed' => 'Invalid credentials',
    'logout_success' => 'Logout successful',
    'register_success' => 'Registration successful',

    // Order messages
    'orders' => [
        'created' => 'Order created successfully',
        'updated' => 'Order updated successfully',
        'deleted' => 'Order deleted successfully',
        'not_found' => 'Order not found',
        'cannot_delete_with_payments' => 'Cannot delete order with associated payments',
        'status_updated' => 'Order status updated successfully',
        'confirmed' => 'Order confirmed successfully',
        'cancelled' => 'Order cancelled successfully',
    ],

    // Payment messages
    'payments' => [
        'processed' => 'Payment processed successfully',
        'failed' => 'Payment processing failed',
        'not_found' => 'Payment not found',
        'already_processed' => 'Payment already processed',
        'invalid_gateway' => 'Invalid payment gateway',
        'gateway_unavailable' => 'Payment gateway unavailable',
        'insufficient_funds' => 'Insufficient funds',
        'card_declined' => 'Card declined',
        'expired_card' => 'Card expired',
        'invalid_card' => 'Invalid card details',
    ],

    // Payment Gateway messages
    'gateways' => [
        'not_found' => 'Payment gateway not found',
        'inactive' => 'Payment gateway is inactive',
        'configuration_error' => 'Payment gateway configuration error',
        'method_not_supported' => 'Payment method not supported by this gateway',
    ],

    // Validation messages
    'validation' => [
        'required' => 'The :attribute field is required',
        'email' => 'The :attribute must be a valid email address',
        'min' => 'The :attribute must be at least :min characters',
        'max' => 'The :attribute may not be greater than :max characters',
        'integer' => 'The :attribute must be an integer',
        'numeric' => 'The :attribute must be a number',
        'in' => 'The selected :attribute is invalid',
        'unique' => 'The :attribute has already been taken',
        'exists' => 'The selected :attribute is invalid',
        'confirmed' => 'The :attribute confirmation does not match',
        'password' => 'The password must be at least 8 characters',
    ],

    // Order validation messages
    'order_validation' => [
        'items_required' => 'At least one item is required',
        'items_array' => 'Items must be an array',
        'items_min' => 'At least one item is required',
        'product_name_required' => 'Product name is required for each item',
        'product_name_string' => 'Product name must be a string',
        'product_name_max' => 'Product name cannot exceed 255 characters',
        'price_required' => 'Price is required for each item',
        'price_numeric' => 'Price must be a number',
        'price_min' => 'Price must be at least 0.01',
        'quantity_required' => 'Quantity is required for each item',
        'quantity_integer' => 'Quantity must be a whole number',
        'quantity_min' => 'Quantity must be at least 1',
        'notes_string' => 'Notes must be a string',
        'notes_max' => 'Notes cannot exceed 1000 characters',
    ],

    // Pagination messages
    'pagination' => [
        'data_retrieved' => 'Data retrieved successfully',
        'no_more_pages' => 'No more pages available',
        'invalid_page' => 'Invalid page number',
    ],

    // File upload messages
    'files' => [
        'uploaded' => 'File uploaded successfully',
        'upload_failed' => 'File upload failed',
        'invalid_type' => 'Invalid file type',
        'too_large' => 'File too large',
        'not_found' => 'File not found',
    ],
];
