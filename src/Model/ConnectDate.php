<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The ConnectDate schema.
 *
 * Generated from the ConnectDate schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ConnectDate
{
    public function __construct(
        /**
         * UTC date-time representation.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $date = null,
        /**
         * User-local calendar date.
         *
         * Format: date.
         *
         * @var string|null
         */
        public ?string $localDate = null,
    ) {
    }

    /**
     * Reads the model from decoded JSON.
     *
     * A value of the wrong type is read as null, so a change on Garmin's side
     * loses that value instead of failing the whole response.
     *
     * @param array<mixed> $data
     *   The decoded JSON object.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            date: Hydrator::string($data, 'date'),
            localDate: Hydrator::string($data, 'localDate'),
        );
    }
}
