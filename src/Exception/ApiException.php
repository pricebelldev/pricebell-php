<?php

declare(strict_types=1);

namespace PriceBell\Exception;

use PriceBell\RawResponse;

/**
 * PriceBell returned a non-success HTTP status.
 */
final class ApiException extends PriceBellException
{
    public readonly int $status;

    public function __construct(
        public readonly RawResponse $rawResponse,
        public readonly mixed $responseBody = null,
        public readonly ?string $errorMessage = null,
        /** The API's error code (such as `rate_limited`), or null when the body has none. */
        public readonly ?string $errorCode = null,
    ) {
        $this->status = $rawResponse->status;
        parent::__construct($errorMessage ?? sprintf('PriceBell API request failed with status %d.', $rawResponse->status), $rawResponse->status);
    }
}
