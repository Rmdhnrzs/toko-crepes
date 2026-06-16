<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', fn (\Illuminate\Http\Request $request) => $request->user());
