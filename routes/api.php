<?php

use App\Http\Controllers\Api\CatatanController;
use Illuminate\Support\Facades\Route;

Route::apiResource('catatan', CatatanController::class);