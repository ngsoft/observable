<?php

declare(strict_types=1);

namespace Observable;

use Psr\EventDispatcher\StoppableEventInterface;

class Event implements StoppableEventInterface
{
    /** @var string */
    protected $type;

    /** @var mixed */
    protected $detail;
    /** @var bool */
    protected $propagationStopped   = false;

    /** @var ?Observable */
    protected ?Observable $observer = null;

    /**
     * @param non-empty-string $type
     * @param mixed            $detail
     */
    public function __construct(string $type, mixed $detail = null)
    {
        if ( ! $type)
        {
            throw new \InvalidArgumentException('$type must be a non empty string');
        }

        $this->type   = $type;
        $this->detail = $detail;
    }

    /** @return bool */
    final public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    /** @return static */
    final public function stopPropagation()
    {
        $this->propagationStopped = true;
        return $this;
    }

    /** @return string */
    final public function getType()
    {
        return $this->type;
    }

    /** @return mixed */
    final public function getDetail()
    {
        return $this->detail;
    }

    /**
     * @param mixed $detail
     *
     * @return static
     */
    final public function setDetail($detail)
    {
        $this->detail = $detail;
        return $this;
    }

    /**
     * @return ?Observable
     */
    final public function getObserver(): ?Observable
    {
        return $this->observer;
    }

    /**
     * @param Observable $observer
     *
     * @return static
     */
    final public function setObserver(Observable $observer)
    {
        $this->observer = $observer;
        return $this;
    }

    /**
     * @param non-empty-string $type
     * @param mixed            $detail
     *
     * @return static
     */
    public static function newEvent(string $type, mixed $detail = null)
    {
        return new static($type, $detail);
    }
}
