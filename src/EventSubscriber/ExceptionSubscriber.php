<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ExceptionSubscriber implements EventSubscriberInterface
{
    public function onAll($event): void
    {
        // ...
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'all' => 'onAll',
        ];
    }
}
