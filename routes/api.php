<?php

use App\Http\Controllers\Api\PropertySearchController;
use Illuminate\Support\Facades\Route;

Route::get('/properties/search', PropertySearchController::class);
