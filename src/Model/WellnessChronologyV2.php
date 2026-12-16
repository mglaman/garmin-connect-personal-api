<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains chronological metadata about the daily summary
 *
 * Generated from the WellnessChronologyV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class WellnessChronologyV2
{
    public function __construct(
        /**
         * UTC/GMT timestamp of the first wellness data.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $startTimestampGmt = null,
        /**
         * User's local timestamp of the first wellness data.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $startTimestampLocal = null,
        /**
         * UTC/GMT timestamp of the last wellness data.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $endTimestampGmt = null,
        /**
         * User's local timestamp of the last wellness data.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $endTimestampLocal = null,
        /**
         * Total duration of wellness data.
         *
         * Example: 57600000.
         *
         * @var int|null
         */
        public ?int $totalDurationInMillis = null,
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
            startTimestampGmt: Hydrator::string($data, 'startTimestampGmt'),
            startTimestampLocal: Hydrator::string($data, 'startTimestampLocal'),
            endTimestampGmt: Hydrator::string($data, 'endTimestampGmt'),
            endTimestampLocal: Hydrator::string($data, 'endTimestampLocal'),
            totalDurationInMillis: Hydrator::int($data, 'totalDurationInMillis'),
        );
    }
}
