<?php namespace Matth\EventStack\Bridge\PhoneTrack\Events;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Matth\EventStack\Services\Common\RabbitMqLog;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Matth\EventStack\Bridge\PhoneTrack\DTOs\PhoneTrack\DevicePositionUpdateDTO;

class PositionUpdateEvent implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, SerializesModels, Queueable;

    public DevicePositionUpdateDTO $dto;

    public function __construct(DevicePositionUpdateDTO $dto) {
        $this->dto = $dto;
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }

    public function handle() {
        RabbitMqLog::text(-1, "*** PositionUpdateEvent handle");
    }
}
