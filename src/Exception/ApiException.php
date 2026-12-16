<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Exception;

use Psr\Http\Message\ResponseInterface;

/**
 * Garmin answered with an error status.
 *
 * The exception code is the HTTP status. Garmin's errors usually have no
 * body, so the message is the reason phrase.
 */
class ApiException extends \RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?ResponseInterface $response = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $response?->getStatusCode() ?? 0, $previous);
    }

    public static function fromResponse(ResponseInterface $response, string $uri): self
    {
        return new self(
            sprintf('Garmin answered %s with %d %s.', $uri, $response->getStatusCode(), $response->getReasonPhrase()),
            $response,
        );
    }
}
