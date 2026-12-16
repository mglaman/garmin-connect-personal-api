<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Token;

/**
 * Keeps the access token between requests.
 *
 * Trading the API key for a token is a request of its own, and Garmin rate
 * limits its API, so store the token somewhere that outlives a request, like
 * a cache or a database.
 */
interface TokenStore
{
    public function get(): ?AccessToken;

    public function set(AccessToken $token): void;
}
