<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The MultiValueWellnessChartItemDTO schema.
 *
 * Generated from the MultiValueWellnessChartItemDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MultiValueWellnessChartItem
{
    public function __construct(
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * A map of stress metric names (overallStressLevel,
         * highStressDuration, mediumStressDuration, lowStressDuration, and
         * restStressDuration) to their corresponding values. Durations are
         * provided in seconds.
         *
         * @var array<string, float>|null
         */
        public ?array $values = null,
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
            calendarDate: Hydrator::string($data, 'calendarDate'),
            values: Hydrator::floatMap($data, 'values'),
        );
    }
}
