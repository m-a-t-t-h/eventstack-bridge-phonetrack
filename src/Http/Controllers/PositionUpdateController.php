<?php namespace Matth\EventStack\Feeds\Android\Gps\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Matth\EventStack\Bridge\PhoneTrack\Events\PositionUpdateEvent;

class PositionUpdateController
{
    public static function update(Request $request)
    {
        $validator = Validator::make($request->query(), [
            "timestamp" => ["required", "integer"],
            "deviceid"  => ["required", "string"],
            "lat"       => ["required", "numeric"],
            "lon"       => ["required", "numeric"],
            "spd"       => ["required", "numeric"],
            "brg"       => ["sometimes"], // <-- this is a bit flakey at source
            "alt"       => ["required", "numeric"],
            "batt"      => ["required", "numeric"],
            "acc"       => ["required", "numeric"],
            "sat"       => ["required", "integer"],
        ]);

        if ($validator->fails()) {
            \Log::error(__CLASS__ . " validation failed: " . $validator->errors());

            return response()->json(["error" => "validation failed"], 412);
        }

        if ($validated = $validator->validate()) {
            $event = new PositionUpdateEvent()
                ->forDeviceGuid($validated["deviceid"])
                ->withTimestamp($validated["timestamp"])
                ->withLatLong($validated["lat"], $validated["lon"])
                ->withSpeed($validated["spd"])
                ->withBearing($validated["brg"])
                ->withAlt($validated["alt"])
                ->withBattery($validated["batt"])
                ->withAcceleration($validated["acc"])
                ->withSatellites($validated["sat"]);

            // ---- Broadcast the internal event
            //
            //      In this implementation, there's a listener in the service provider boot method
            //
            event($event);

            return response()->json(['msg' => 'ok']);
        }

        return response()->json(["error" => "unknown error"], 500);
    }
}
