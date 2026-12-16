<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * A summary of a specific type of data associated with the wellness
 * activity. Includes the type of data, the minimum value, maximum
 * value, and average value.
 *
 * Generated from the SummaryTypeDataDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SummaryTypeData
{
    public function __construct(
        /**
         * One of: HEART_RATE, WRIST_HEART_RATE, STRESS, RESPIRATION, SPO2,
         * RMSSD_HRV, SDRR_HRV.
         *
         * @var string|null
         */
        public ?string $summaryType = null,
        /**
         * @var float|null
         */
        public ?float $minValue = null,
        /**
         * @var float|null
         */
        public ?float $maxValue = null,
        /**
         * @var float|null
         */
        public ?float $avgValue = null,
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
            summaryType: Hydrator::string($data, 'summaryType'),
            minValue: Hydrator::float($data, 'minValue'),
            maxValue: Hydrator::float($data, 'maxValue'),
            avgValue: Hydrator::float($data, 'avgValue'),
        );
    }
}
