<?php

use Illuminate\Support\Facades\Route;

Route::get('/docs', function () {
    return view('swagger.index');
})->name('api.docs');

Route::get('/docs/json', function () {
    $swagger = \OpenApi\Generator::scan([app_path('Http/Controllers')]);
    return response()->json($swagger->toArray());
})->name('api.docs.json');