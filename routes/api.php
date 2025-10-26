<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
Route::group(['prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('refresh-token', [AuthController::class, 'refreshToken']);
});
Route::group(['prefix' => 'orders'], function () {
    Route::post('create', [OrderController::class, 'createOrder'])->middleware('jwt');
    Route::put('{id}', [OrderController::class, 'updateOrder'])->middleware('jwt');
    Route::put('{orderId}/items/{itemId}', [OrderController::class, 'updateOrderItem'])->middleware('jwt');
    Route::get('{id}', [OrderController::class, 'getOrder'])->middleware('jwt');
    Route::get('list/{status}', [OrderController::class, 'getOrders'])->middleware('jwt');
    Route::delete('{id}', [OrderController::class, 'deleteOrder'])->middleware('jwt');
});
Route::group(['prefix' => 'payments'], function () {
    Route::get('methods', [PaymentController::class, 'getPaymentMethod'])->middleware('jwt');
    Route::post('make', [PaymentController::class, 'makePayment'])->middleware('jwt');
    Route::post('callback/{paymentId}', [PaymentController::class, 'callback'])->middleware('jwt');
    Route::get('order/{orderId}', [PaymentController::class, 'getPaymentWithOrder'])->middleware('jwt');
});
