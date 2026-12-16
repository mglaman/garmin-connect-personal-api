<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about hydration. All values are given in
 * milliliters (ml).
 *
 * Generated from the HydrationV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HydrationV2
{
    public function __construct(
        /**
         * User's daily hydration goal (this can change day-to-day).
         *
         * Example: 2000.
         *
         * @var int|null
         */
        public ?int $goalInMl = null,
        /**
         * User's daily hydration goal (this can change day-to-day). Due to
         * unique client requirements for converting and displaying hydration
         * goals and values, this value is NOT rounded.
         *
         * Example: 2000.4321.
         *
         * @var float|null
         */
        public ?float $goalInFractionalMl = null,
        /**
         * Actual water consumed for the day. Due to unique client requirements
         * for converting and displaying hydration goals and values, this value
         * is NOT rounded.
         *
         * Example: 1000.4321.
         *
         * @var float|null
         */
        public ?float $consumedInFractionalMl = null,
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
            goalInMl: Hydrator::int($data, 'goalInMl'),
            goalInFractionalMl: Hydrator::float($data, 'goalInFractionalMl'),
            consumedInFractionalMl: Hydrator::float($data, 'consumedInFractionalMl'),
        );
    }
}
