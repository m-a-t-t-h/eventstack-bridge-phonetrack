<?php namespace Matth\EventStack\Bridge\PhoneTrack\DTOs\PhoneTrack;

/**
 * @todo Move under src/DTOs to then remove DTOs\PhoneTrack from the namespace, since it's already specified
 */

class DevicePositionUpdateDTO
{
    public string $device_guid;
    public float  $lat;
    public float  $lon;
    public ?int   $timestamp;
    public float  $alt;
    public float  $spd;
    public ?float $brg;
    public float  $acc;
    public float  $battery;
    public int    $satellites;

    public function fromRequest(array $request): self
    {
        $this->device_guid = $request["deviceid"];
        $this->timestamp   = $request["timestamp"];
        $this->lat         = $request["lat"];
        $this->lon         = $request["lon"];
        $this->spd         = $request["spd"];
        $this->brg         = $request["brg"];
        $this->alt         = $request["alt"];
        $this->battery     = $request["batt"];
        $this->acc         = $request["acc"];
        $this->satellites  = $request["sat"];

        return $this;
    }
}
