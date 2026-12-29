<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'TestTodoosBackend',
        'purpose' => 'Dummy Laravel backend for Todooos GitHub integration testing',
    ]);
});
