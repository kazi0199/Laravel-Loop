<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NestedController;

Route::get('/',[NestedController::class,'index']);

Route::get('/create',[NestedController::class,'create']);

Route::post('/store',[NestedController::class,'store']);


