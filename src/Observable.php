<?php

declare(strict_types=1);

namespace Observable;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\EventDispatcher\ListenerProviderInterface;

interface Observable extends EventDispatcherInterface, ListenerProviderInterface
{
    /**
     * @param Event $event
     *
     * @return Event
     */
    public function dispatchEvent(Event $event): Event;

    /**
     * @param non-empty-string $type
     * @param callable         $listener
     */
    public function addEventListener(string $type, $listener);
}
