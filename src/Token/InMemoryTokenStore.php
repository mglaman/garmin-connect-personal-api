<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Token;

/**
 * Keeps the access token for as long as the object lives.
 *
 * Fine for scripts. For a website, store the token somewhere that outlives a
 * request.
 */
final class InMemoryTokenStore implements TokenStore
{
    private ?AccessToken $token = null;

    public function get(): ?AccessToken
    {
        return $this->token;
    }

    public function set(AccessToken $token): void
    {
        $this->token = $token;
    }
}
