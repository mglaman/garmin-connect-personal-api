<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about respiration. All values are given in
 * breaths-per-minute.
 *
 * Generated from the RespirationV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class RespirationV2
{
    public function __construct(
        /**
         * Average respiration rate for the day.
         *
         * Example: 15.
         *
         * @var int|null
         */
        public ?int $avgValue = null,
        /**
         * Maximum respiration rate for the day.
         *
         * Example: 20.
         *
         * @var int|null
         */
        public ?int $maxValue = null,
        /**
         * Minimum respiration rate for the day.
         *
         * Example: 10.
         *
         * @var int|null
         */
        public ?int $minValue = null,
        /**
         * Latest respiration rate for the day.
         *
         * Example: 18.
         *
         * @var int|null
         */
        public ?int $latestValue = null,
        /**
         * UTC/GMT timestamp of the latest reading (no local equivalent is
         * available).
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $latestTimestampGmt = null,
        /**
         * Respiration algorithm used.
         *
         * Example: 100.
         *
         * @var int|null
         */
        public ?int $algorithmVersion = null,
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
            avgValue: Hydrator::int($data, 'avgValue'),
            maxValue: Hydrator::int($data, 'maxValue'),
            minValue: Hydrator::int($data, 'minValue'),
            latestValue: Hydrator::int($data, 'latestValue'),
            latestTimestampGmt: Hydrator::string($data, 'latestTimestampGmt'),
            algorithmVersion: Hydrator::int($data, 'algorithmVersion'),
        );
    }
}
