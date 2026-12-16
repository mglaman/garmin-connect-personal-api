<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SleepScoreItem schema.
 *
 * Generated from the SleepScoreItem schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SleepScoreItem
{
    public function __construct(
        /**
         * Numeric value, 0-100, of this sleep score component.
         *
         * @var int|null
         */
        public ?int $value = null,
        /**
         * Qualitative label for the score (EXCELLENT, GOOD, FAIR, POOR, or
         * INVALID).
         *
         * @var string|null
         */
        public ?string $qualifierKey = null,
        /**
         * Lower bound of the optimal range for this score component.
         *
         * @var float|null
         */
        public ?float $optimalStart = null,
        /**
         * Upper bound of the optimal range for this score component.
         *
         * @var float|null
         */
        public ?float $optimalEnd = null,
        /**
         * Lower bound of the optimal range for this score component, in
         * seconds. Only applicable for the light, deep, and REM components.
         *
         * @var float|null
         */
        public ?float $idealStartInSeconds = null,
        /**
         * Upper bound of the optimal range for this score component, in
         * seconds. Only applicable for the light, deep, and REM components.
         *
         * @var float|null
         */
        public ?float $idealEndInSeconds = null,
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
            value: Hydrator::int($data, 'value'),
            qualifierKey: Hydrator::string($data, 'qualifierKey'),
            optimalStart: Hydrator::float($data, 'optimalStart'),
            optimalEnd: Hydrator::float($data, 'optimalEnd'),
            idealStartInSeconds: Hydrator::float($data, 'idealStartInSeconds'),
            idealEndInSeconds: Hydrator::float($data, 'idealEndInSeconds'),
        );
    }
}
