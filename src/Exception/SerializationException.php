<?php

declare(strict_types=1);

namespace PriceBell\Exception;

/**
 * A request value cannot be represented safely on the wire.
 */
final class SerializationException extends PriceBellException
{
    public function __construct(string $message, public readonly ?string $param = null, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
