<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['message' => 'Hello Simona, your Dashboard API is online!','status'=> 'success'];
});
