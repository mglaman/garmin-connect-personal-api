<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * HRV baseline information
 *
 * Generated from the BaselineScoreDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BaselineScore
{
    public function __construct(
        /**
         * Upper bound of the 'LOW' HRV range
         *
         * @var int|null
         */
        public ?int $lowUpper = null,
        /**
         * Lower bound of the 'BALANCED' HRV range
         *
         * @var int|null
         */
        public ?int $balancedLow = null,
        /**
         * Upper bound of the 'BALANCED' HRV range
         *
         * @var int|null
         */
        public ?int $balancedUpper = null,
        /**
         * Marker value used to mark where the current HRV weekly average falls
         * within the applicable status range
         *
         * @var float|null
         */
        public ?float $markerValue = null,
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
            lowUpper: Hydrator::int($data, 'lowUpper'),
            balancedLow: Hydrator::int($data, 'balancedLow'),
            balancedUpper: Hydrator::int($data, 'balancedUpper'),
            markerValue: Hydrator::float($data, 'markerValue'),
        );
    }
}
