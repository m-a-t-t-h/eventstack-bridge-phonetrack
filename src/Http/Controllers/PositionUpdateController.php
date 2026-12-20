<?php namespace Matth\EventStack\Bridge\PhoneTrack\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Matth\EventStack\Services\Common\RabbitMqLog;
use Matth\EventStack\Bridge\PhoneTrack\Events\PositionUpdateEvent;
use Matth\EventStack\Bridge\PhoneTrack\DTOs\PhoneTrack\DevicePositionUpdateDTO;

class PositionUpdateController
{
    public static function update(Request $request)
    {
        try {
            self::doUpdate($request);
        }
        catch (\Throwable $e) {
            RabbitMqLog::text(-1, "PositionUpdateController: update failed: " . $e->getMessage());

            \Log::error($e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        }
    }

    protected static function doUpdate(Request $request)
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
            RabbitMqLog::text(-1, "PositionUpdateController: validation failed: " . $validator->errors());
            \Log::error(__CLASS__ . " validation failed: " . $validator->errors());
            return response()->json(["error" => "validation failed"], 412);
        }

        if ($validated = $validator->validate()) {

            $dto = new DevicePositionUpdateDTO();
            $dto->fromRequest($validated);
            $event = new PositionUpdateEvent($dto);

            // ---- Broadcast the internal event
            //
            //      In this implementation, there's a listener in the service provider boot method
            //
            event($event);

            return response()->json(['msg' => 'ok']);
        }

        RabbitMqLog::text(-1, "PositionUpdateController: unknown error");
        return response()->json(["error" => "unknown error"], 500);
    }
}
