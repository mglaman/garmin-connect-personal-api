<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about heart rate. Values are given in
 * beats-per-minute (BPM).
 *
 * Generated from the HeartRateV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HeartRateV2
{
    public function __construct(
        /**
         * Minimum 2-minute average heart rate for the day, or the absolute
         * minimum if no 2-minute average is available.
         *
         * Example: 60.
         *
         * @var int|null
         */
        public ?int $minValue = null,
        /**
         * Maximum 2-minute average heart rate for the day, or the absolute
         * maximum if no 2-minute average is available.
         *
         * Example: 180.
         *
         * @var int|null
         */
        public ?int $maxValue = null,
        /**
         * Resting heart rate for the day, or the absolute minimum if no
         * resting value is available.
         *
         * Example: 100.
         *
         * @var int|null
         */
        public ?int $restingValue = null,
        /**
         * Number of abnormal heart rate alerts for the day.
         *
         * Example: 0.
         *
         * @var int|null
         */
        public ?int $alertCount = null,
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
            minValue: Hydrator::int($data, 'minValue'),
            maxValue: Hydrator::int($data, 'maxValue'),
            restingValue: Hydrator::int($data, 'restingValue'),
            alertCount: Hydrator::int($data, 'alertCount'),
        );
    }
}
