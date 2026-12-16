<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Exception;

/**
 * Garmin refused to trade the personal API key for a token.
 *
 * The key may have expired or been deleted in Garmin Connect.
 */
final class InvalidApiKeyException extends ApiException
{
}
