<?php

declare(strict_types=1);

namespace Observable;

final class EventListener implements Version
{
    /** @var null|EventDispatcher */
    private static $instance = null;

    /**
     * @return EventDispatcher
     */
    public static function getInstance()
    {
        if ( ! self::$instance)
        {
            self::$instance = new EventDispatcher();
        }

        return self::$instance;
    }

    /**
     * @param non-empty-string $eventType
     * @param callable         $listener
     * @param int              $priority  greater priority will be executed first
     */
    public static function addEventListener(string $eventType, $listener, int $priority = 100)
    {
        self::getInstance()->addEventListener($eventType, $listener, $priority);
    }

    /**
     * @param non-empty-string $eventType
     * @param mixed            $data
     *
     * @return Event
     */
    public static function dispatchEvent(string $eventType, $data = null)
    {
        return self::getInstance()->dispatchEvent(new Event($eventType, $data));
    }
}
