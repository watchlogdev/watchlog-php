<?php

declare(strict_types=1);

namespace Watchlog\Exception;

use Watchlog\RawResponse;

/**
 * Watchlog returned a non-success HTTP status.
 */
final class ApiException extends WatchlogException
{
    public readonly int $status;

    public function __construct(
        public readonly RawResponse $rawResponse,
        public readonly mixed $responseBody = null,
        public readonly ?string $errorMessage = null,
        /** The API's error code (such as `insufficient_credits`), or null when the body has none. */
        public readonly ?string $errorCode = null,
    ) {
        $this->status = $rawResponse->status;
        parent::__construct($errorMessage ?? sprintf('Watchlog API request failed with status %d.', $rawResponse->status), $rawResponse->status);
    }
}
