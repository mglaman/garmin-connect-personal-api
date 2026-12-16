<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Analysis of the user's menstrual cycle type
 *
 * Generated from the CycleTypeAnalysisDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class CycleTypeAnalysis
{
    public function __construct(
        /**
         * Number of days the cycle length deviates from the user's median
         * cycle length.
         *
         * @var int|null
         */
        public ?int $cycleLengthDeviationDays = null,
        /**
         * @var ConnectDate|null
         */
        public ?ConnectDate $cycleStartDate = null,
        /**
         * The classified type of the cycle.
         *
         * @var string|null
         */
        public ?string $cycleType = null,
        /**
         * A measure of how much the user's cycle lengths vary across recent
         * cycles.
         *
         * @var int|null
         */
        public ?int $cycleVariability = null,
        /**
         * A classifier label describing the level of cycle variability.
         *
         * @var string|null
         */
        public ?string $cycleVariabilityClassifier = null,
        /**
         * Number of days the follicular phase length deviates from the user's
         * typical length.
         *
         * @var int|null
         */
        public ?int $follicularLengthDeviationDays = null,
        /**
         * Indicates whether amenorrhea (absence of menstruation) was detected.
         *
         * @var bool|null
         */
        public ?bool $hasAmenorrhea = null,
        /**
         * Indicates whether this cycle was classified as atypical compared to
         * the user's history.
         *
         * @var bool|null
         */
        public ?bool $isAtypical = null,
        /**
         * Number of days the luteal phase length deviates from the user's
         * typical length.
         *
         * @var int|null
         */
        public ?int $lutealLengthDeviationDays = null,
        /**
         * The user's median cycle length, in days, calculated from recent
         * cycle history.
         *
         * @var int|null
         */
        public ?int $medianCycleLength = null,
        /**
         * A classifier label describing the median cycle length.
         *
         * @var string|null
         */
        public ?string $medianCycleLengthClassifier = null,
        /**
         * Number of days the period length deviates from the user's typical
         * period length.
         *
         * @var int|null
         */
        public ?int $periodLengthDeviationDays = null,
        /**
         * Number of recent periods classified as prolonged.
         *
         * @var int|null
         */
        public ?int $prolongedPeriods = null,
        /**
         * A classifier label describing whether the user tends to have
         * prolonged periods.
         *
         * @var string|null
         */
        public ?string $prolongedPeriodsClassifier = null,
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
            cycleLengthDeviationDays: Hydrator::int($data, 'cycleLengthDeviationDays'),
            cycleStartDate: Hydrator::object($data, 'cycleStartDate', ConnectDate::fromArray(...)),
            cycleType: Hydrator::string($data, 'cycleType'),
            cycleVariability: Hydrator::int($data, 'cycleVariability'),
            cycleVariabilityClassifier: Hydrator::string($data, 'cycleVariabilityClassifier'),
            follicularLengthDeviationDays: Hydrator::int($data, 'follicularLengthDeviationDays'),
            hasAmenorrhea: Hydrator::bool($data, 'hasAmenorrhea'),
            isAtypical: Hydrator::bool($data, 'isAtypical'),
            lutealLengthDeviationDays: Hydrator::int($data, 'lutealLengthDeviationDays'),
            medianCycleLength: Hydrator::int($data, 'medianCycleLength'),
            medianCycleLengthClassifier: Hydrator::string($data, 'medianCycleLengthClassifier'),
            periodLengthDeviationDays: Hydrator::int($data, 'periodLengthDeviationDays'),
            prolongedPeriods: Hydrator::int($data, 'prolongedPeriods'),
            prolongedPeriodsClassifier: Hydrator::string($data, 'prolongedPeriodsClassifier'),
        );
    }
}
