<?php namespace Matth\EventStack\Bridge\PhoneTrack\Services;

use Matth\EventStack\Services\Common\RabbitMqLog;
use Matth\EventStack\Bridge\PhoneTrack\PhoneTrackGuids;
use Matth\EventStack\Bridge\PhoneTrack\Events\PositionUpdateEvent;

class RabbitMq
{
    public static function sendPositionUpdate(PositionUpdateEvent $event)
    {
        $event = [
            "event"   => __CLASS__,
            "payload" => [
                "device_guid" => "1", // <-- This isn't supported (yet) other than being mandatory
                "timestamp"   => $event->dto->timestamp,
                "lat"         => $event->dto->lat,
                "lon"         => $event->dto->lon,
                "alt"         => $event->dto->alt,
                "spd"         => $event->dto->spd,
                "brg"         => $event->dto->brg,
                "acc"         => $event->dto->acc,
                "batt"        => $event->dto->battery,
                "satellites"  => $event->dto->satellites,
            ],
        ];

        // ---- Send the event to the configured exchange, by default x-android-gps
        //
        RabbitMqLog::json(guid: PhoneTrackGuids::POSITION_UPDATE, array: $event, exchange: config("eventstack-bridge-phonetrack.PHONETRACK_EXCHANGE"));

        // ---- Also send to the broadcast log if APP_DEBUG is enabled
        //
        if (env("APP_DEBUG")) {
            RabbitMqLog::json(guid: PhoneTrackGuids::POSITION_UPDATE, array: $event);
        }
    }
}
