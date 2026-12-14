<?php

use Illuminate\Support\Facades\Route;
use Matth\EventStack\Feeds\Android\Gps\Http\Controllers\PositionUpdateController;


Route::get(
    config("eventstack-bridge-phonetrack.PHONETRACK_ENDPOINT_PATH"),
    [PositionUpdateController::class, "update"]
)->name("phonetrack.position-update");
