<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/lockApp', function () {
    if (request('key') !== 'B123456s') {
        abort(403);
    }
    File::put(storage_path('framework/app-locked'), 'locked');
    return '✅ App is now locked.';
});

Route::get('/unlockApp', function () {
    if (request('key') !== 'B123456s') {
        abort(403);
    }
    File::delete(storage_path('framework/app-locked'));
    return '✅ App is now unlocked.';
});
