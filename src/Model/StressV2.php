<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about stress. Garmin stress levels are given on
 * a scale of 0 to 100.
 *
 * Generated from the StressV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class StressV2
{
    public function __construct(
        /**
         * Average Garmin stress level.
         *
         * Example: 50.
         *
         * @var int|null
         */
        public ?int $avgLevel = null,
        /**
         * Maximum Garmin stress level.
         *
         * Example: 100.
         *
         * @var int|null
         */
        public ?int $maxLevel = null,
        /**
         * Proportion of time spent in rest.
         *
         * Example: 0.47.
         *
         * @var float|null
         */
        public ?float $restProportion = null,
        /**
         * Proportion of time spent in activity stress.
         *
         * Example: 0.06.
         *
         * @var float|null
         */
        public ?float $activityProportion = null,
        /**
         * Proportion of time spent in uncategorized stress.
         *
         * Example: 0.03.
         *
         * @var float|null
         */
        public ?float $uncategorizedProportion = null,
        /**
         * Proportion of time spent in low stress.
         *
         * Example: 0.22.
         *
         * @var float|null
         */
        public ?float $lowStressProportion = null,
        /**
         * Proportion of time spent in medium stress.
         *
         * Example: 0.19.
         *
         * @var float|null
         */
        public ?float $mediumStressProportion = null,
        /**
         * Proportion of time spent in high stress.
         *
         * Example: 0.03.
         *
         * @var float|null
         */
        public ?float $highStressProportion = null,
        /**
         * Stress qualifier/descriptor for the day.
         *
         * One of: calm, balanced, stressful, very_stressful, calm_awake,
         * balanced_awake, stressful_awake, very_stressful_awake, unknown.
         * Example: 'very_stressful'.
         *
         * @var string|null
         */
        public ?string $qualifier = null,
        /**
         * Total duration of stress data.
         *
         * Example: 57600000.
         *
         * @var int|null
         */
        public ?int $totalDurationInMillis = null,
        /**
         * Duration of rest.
         *
         * Example: 27000000.
         *
         * @var int|null
         */
        public ?int $restDurationInMillis = null,
        /**
         * Duration of activity stress.
         *
         * Example: 3600000.
         *
         * @var int|null
         */
        public ?int $activityDurationInMillis = null,
        /**
         * Duration of uncategorized stress.
         *
         * Example: 1800000.
         *
         * @var int|null
         */
        public ?int $uncategorizedDurationInMillis = null,
        /**
         * Duration of low stress.
         *
         * Example: 12600000.
         *
         * @var int|null
         */
        public ?int $lowStressDurationInMillis = null,
        /**
         * Duration of medium stress.
         *
         * Example: 10800000.
         *
         * @var int|null
         */
        public ?int $mediumStressDurationInMillis = null,
        /**
         * Duration of high stress.
         *
         * Example: 1800000.
         *
         * @var int|null
         */
        public ?int $highStressDurationInMillis = null,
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
            avgLevel: Hydrator::int($data, 'avgLevel'),
            maxLevel: Hydrator::int($data, 'maxLevel'),
            restProportion: Hydrator::float($data, 'restProportion'),
            activityProportion: Hydrator::float($data, 'activityProportion'),
            uncategorizedProportion: Hydrator::float($data, 'uncategorizedProportion'),
            lowStressProportion: Hydrator::float($data, 'lowStressProportion'),
            mediumStressProportion: Hydrator::float($data, 'mediumStressProportion'),
            highStressProportion: Hydrator::float($data, 'highStressProportion'),
            qualifier: Hydrator::string($data, 'qualifier'),
            totalDurationInMillis: Hydrator::int($data, 'totalDurationInMillis'),
            restDurationInMillis: Hydrator::int($data, 'restDurationInMillis'),
            activityDurationInMillis: Hydrator::int($data, 'activityDurationInMillis'),
            uncategorizedDurationInMillis: Hydrator::int($data, 'uncategorizedDurationInMillis'),
            lowStressDurationInMillis: Hydrator::int($data, 'lowStressDurationInMillis'),
            mediumStressDurationInMillis: Hydrator::int($data, 'mediumStressDurationInMillis'),
            highStressDurationInMillis: Hydrator::int($data, 'highStressDurationInMillis'),
        );
    }
}
