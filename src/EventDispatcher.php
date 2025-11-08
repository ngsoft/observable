<?php

declare(strict_types=1);

namespace Observable;

final class EventDispatcher implements Observable, Version
{
    private $listeners = [];

    public function dispatchEvent(Event $event): Event
    {
        if ( ! $event->isPropagationStopped())
        {
            $event->setObserver($this);

            foreach ($this->getListenersForEvent($event) as $listener)
            {
                $listener($event);
            }
        }

        return $event;
    }

    /**
     * @param non-empty-string $type
     * @param callable         $listener
     * @param int              $priority greater priority will be executed first
     */
    public function addEventListener(string $type, $listener, int $priority = 100)
    {
        if ( ! $type)
        {
            throw new \InvalidArgumentException('$type must be a non empty string');
        }

        if ( ! isset($this->listeners[$type]))
        {
            $this->listeners[$type] = [];
        }

        if ( ! isset($this->listeners[$type][$priority]))
        {
            $this->listeners[$type][$priority] = [];
        }
        $this->listeners[$type][$priority][] = $listener;
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(object $event)
    {
        if (false === $event instanceof Event)
        {
            return $event;
        }

        return $this->dispatchEvent($event);
    }

    /**
     * {@inheritdoc}
     */
    public function getListenersForEvent(object $event): iterable
    {
        if ($event instanceof Event)
        {
            $type = $event->getType();

            if ( ! empty($this->listeners[$type]))
            {
                krsort($this->listeners[$type]);

                foreach ($this->listeners[$type] as $listenersSortedByPriority)
                {
                    foreach ($listenersSortedByPriority as $listener)
                    {
                        if ($event->isPropagationStopped())
                        {
                            return;
                        }

                        yield $listener;
                    }
                }
            }
        }
    }
}
