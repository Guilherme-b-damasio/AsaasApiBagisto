<?php

use Illuminate\Support\Facades\Route;
use Webkul\AsaasApi\Http\Controllers\AsaasController;

Route::post('redirect', [AsaasController::class, 'redirect'])->name('asaas.redirect');
Route::post('ipn', [AsaasController::class, 'ipn'])->name('asaas.ipn');
