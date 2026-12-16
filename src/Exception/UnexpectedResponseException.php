<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Exception;

/**
 * Garmin answered, but not with what the API documents.
 */
final class UnexpectedResponseException extends \UnexpectedValueException
{
}
