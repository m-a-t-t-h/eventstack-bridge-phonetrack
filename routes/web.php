<?php

use Illuminate\Support\Facades\Route;
use Matth\EventStack\Bridge\PhoneTrack\Http\Controllers\PositionUpdateController;


Route::get(
    config("eventstack-bridge-phonetrack.PHONETRACK_ENDPOINT_PATH"),
    [PositionUpdateController::class, "update"]
)->name("phonetrack.position-update");
