<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about calories burned and consumed.
 *
 * Generated from the CaloriesV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class CaloriesV2
{
    public function __construct(
        /**
         * Basal metabolic rate (BMR) calories burned for the day.
         *
         * Example: 1000.
         *
         * @var int|null
         */
        public ?int $burnedResting = null,
        /**
         * Active calories burned for the day.
         *
         * Example: 500.
         *
         * @var int|null
         */
        public ?int $burnedActive = null,
        /**
         * Total calories burned for the day.
         *
         * Example: 1500.
         *
         * @var int|null
         */
        public ?int $burnedTotal = null,
        /**
         * User goal for daily consumed calories (this can change day-to-day).
         *
         * Example: 2000.
         *
         * @var int|null
         */
        public ?int $consumedGoal = null,
        /**
         * Calories consumed for the day.
         *
         * Example: 1200.
         *
         * @var int|null
         */
        public ?int $consumedValue = null,
        /**
         * Remaining calories the user should consume to reach their goal for
         * the day, adjusted upwards for any burned active calories (e.g.:
         * `consumedGoal` - `consumedValue` + `burnedActive`). If negative, the
         * user has already exceeded their goal.
         *
         * Example: 1300.
         *
         * @var int|null
         */
        public ?int $consumedRemaining = null,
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
            burnedResting: Hydrator::int($data, 'burnedResting'),
            burnedActive: Hydrator::int($data, 'burnedActive'),
            burnedTotal: Hydrator::int($data, 'burnedTotal'),
            consumedGoal: Hydrator::int($data, 'consumedGoal'),
            consumedValue: Hydrator::int($data, 'consumedValue'),
            consumedRemaining: Hydrator::int($data, 'consumedRemaining'),
        );
    }
}
