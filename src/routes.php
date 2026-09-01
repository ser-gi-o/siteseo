<?php

use Illuminate\Support\Facades\Route;
use Srg\SiteSeo\Http\Controllers\TagController;

$path = config('siteseo.path', 'siteseo');
$resourceName = last(explode('/', $path));

Route::resource($path, TagController::class)
    ->parameters([$resourceName => 'tag'])
    ->names('siteseo');
