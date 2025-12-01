<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::redirect('/', '/items');

Route::resource('items', ItemController::class);
