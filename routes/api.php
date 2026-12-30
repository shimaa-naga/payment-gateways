<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/payment/process', [PaymentController::class, 'paymentProcess']);
Route::match(['GET','POST'],'/payment/callback', [PaymentController::class, 'callBack']);




//use App\Http\Controllers\MyFatoorahController;
//Route::post('/payment/invoice', [MyFatoorahController::class, 'createInvoice']);
//Route::get('/payment/callback', [MyFatoorahController::class, 'callback'])->name('myfatoorah.callback');
//Route::get('/payment/error', [MyFatoorahController::class, 'error'])->name('myfatoorah.error');
////
