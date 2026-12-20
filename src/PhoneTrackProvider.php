<?php namespace Matth\EventStack\Bridge\PhoneTrack;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Matth\EventStack\Services\Common\RabbitMqLog;
use Matth\EventStack\Common\Services\UsesRabbitMq;
use Matth\EventStack\Bridge\PhoneTrack\Services\RabbitMq;
use Matth\EventStack\Bridge\PhoneTrack\Events\PositionUpdateEvent;

/**
 * The PhoneTrack package provides a bridge to forward incoming HTTP requests on the configured endpoint to a RabbitMQ exchange
 */
class PhoneTrackProvider extends ServiceProvider
{
    use UsesRabbitMq;

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/config.php', 'eventstack-bridge-phonetrack');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/config.php' => config_path('eventstack-bridge-phonetrack.php'),
        ], 'eventstack-bridge-phonetrack');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        /**
         * Listen for the internal PositionUpdateEvent broadcast by the update controller
         */
        Event::listen(PositionUpdateEvent::class, function (PositionUpdateEvent $event) {
            RabbitMq::sendPositionUpdate($event);
        });
    }
}
