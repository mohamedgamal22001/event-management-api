<?php

use Illuminate\Support\Facades\Route;

// The API explorer is the front door for the live demo: it lists every
// endpoint and lets a visitor call them from the browser.
Route::get('/', fn () => redirect('/docs/', 302));
