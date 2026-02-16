<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('ocr');
});

Route::post('/ocr/extract', [\App\Http\Controllers\OcrController::class, 'extract']);

