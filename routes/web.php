<?php

use App\Http\Controllers\SeoPageController;
use Illuminate\Support\Facades\Route;


Route::get('/{any?}', [SeoPageController::class, 'show'])
    ->where('any', '^(?!admin|storage).*$');
