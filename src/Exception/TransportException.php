<?php

declare(strict_types=1);

namespace Watchlog\Exception;

/**
 * The request failed before a complete HTTP response was received.
 */
final class TransportException extends WatchlogException
{
    public function __construct(string $message, \Throwable $previous)
    {
        parent::__construct($message . ' ' . $previous->getMessage(), 0, $previous);
    }
}
