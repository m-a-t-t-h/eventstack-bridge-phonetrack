<?php namespace Matth\EventStack\Bridge\PhoneTrack\Services;

use Matth\EventStack\Services\Common\RabbitMqLog;
use Matth\EventStack\Bridge\PhoneTrack\PhoneTrackGuids;
use Matth\EventStack\Bridge\PhoneTrack\Events\PositionUpdateEvent;

class RabbitMq
{
    public static function sendPositionUpdate(PositionUpdateEvent $event)
    {
        $event = [
            "device_guid" => "1", // <-- This isn't supported (yet) other than being mandatory
            "timestamp"   => $event->timestamp,
            "lat"         => $event->lat,
            "lon"         => $event->lon,
            "alt"         => $event->alt,
            "spd"         => $event->spd,
            "hdg"         => $event->hdg,
            "acc"         => $event->acc,
            "batt"        => $event->battery,
            "satellites"  => $event->satellites,
        ];

        // ---- Send the event to the configured exchange, by default x-android-gps
        //
        RabbitMqLog::json(guid: PhoneTrackGuids::POSITION_UPDATE, array: $event, exchange: config("eventstack-bridge-phonetrack.PHONETRACK_EXCHANGE"));

        // ---- Also send to the broadcast log if APP_DEBUG is enabled
        //
        if (config("APP_DEBUG")) {
            RabbitMqLog::json(guid: PhoneTrackGuids::POSITION_UPDATE, array: $event);
        }
    }
}
