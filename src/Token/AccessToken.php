<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Token;

/**
 * An access token traded for a personal API key.
 *
 * Garmin's tokens last 24 hours and can't be refreshed. A new one is traded
 * for the API key again.
 */
final readonly class AccessToken
{
    /**
     * @param string $token
     *   The token, a JWT.
     * @param int $expires
     *   When the token expires, as a Unix timestamp.
     */
    public function __construct(
        public string $token,
        public int $expires,
    ) {
    }

    /**
     * Whether the token expires within the margin.
     *
     * @param int $now
     *   The current Unix timestamp.
     * @param int $margin
     *   Seconds before expiring to treat the token as expired, so it doesn't
     *   expire while a request is in flight.
     */
    public function isExpired(int $now, int $margin = 60): bool
    {
        return $this->expires - $margin <= $now;
    }
}
