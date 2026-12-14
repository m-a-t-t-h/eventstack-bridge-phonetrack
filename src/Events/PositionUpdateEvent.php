<?php namespace Matth\EventStack\Bridge\PhoneTrack\Events;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Matth\EventStack\Services\Common\RabbitMqLog;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class PositionUpdateEvent implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, SerializesModels, Queueable;

    public string $device_guid;
    public float  $lat;
    public float  $lon;
    public ?int    $timestamp;
    public float  $alt;
    public float  $spd;
    public ?float $hdg;
    public float  $acc;
    public float  $battery;
    public int    $satellites;

    public function __construct() {}

    public function forDeviceGuid(string $val): self
    {
        $this->device_guid = $val;

        return $this;
    }

    public function withLatLong(float $lat, float $lon): self
    {
        $this->lat = $lat;
        $this->lon = $lon;

        return $this;
    }

    public function withLat(float $val): self
    {
        $this->lat = $val;

        return $this;
    }

    public function withLon(float $val): self
    {
        $this->lon = $val;

        return $this;
    }

    public function withSpeed(float $val): self
    {
        $this->spd = $val;

        return $this;
    }

    public function withAlt(float $val): self
    {
        $this->alt = $val;

        return $this;
    }

    public function withBearing(?float $val): self
    {
        $this->hdg = $val;

        return $this;
    }

    public function withBattery(float $val): self
    {
        $this->battery = $val;

        return $this;
    }

    public function withAcceleration(float $val): self
    {
        $this->acc = $val;

        return $this;
    }

    public function withSatellites(int $val): self
    {
        $this->satellites = $val;

        return $this;
    }

    public function withTimestamp(?int $val): self
    {
        $this->timestamp = $val;

        return $this;
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }

    public function handle() {
        RabbitMqLog::log("YAYAYAYAYAYAYAYAYAYAYAYAYAYAYAY");
    }
}
