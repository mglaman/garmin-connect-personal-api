<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserGoalHighLowRangeDTO schema.
 *
 * Generated from the UserGoalHighLowRangeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserGoalHighLowRange
{
    public function __construct(
        /**
         * Category or source of the weight goal range.
         *
         * One of: MY_AUTO, LEADER_AUTO, MANUAL, GROUP, MYFITNESSPAL,
         * PREGNANCY.
         *
         * @var string|null
         */
        public ?string $userGoalCategory = null,
        /**
         * Goal metric. This endpoint returns weight goal ranges measured in
         * grams.
         *
         * One of: WEIGHT_GRAMS.
         *
         * @var string|null
         */
        public ?string $userGoalType = null,
        /**
         * Start date of the weight goal range.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $startDate = null,
        /**
         * End date of the weight goal range.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $endDate = null,
        /**
         * Lower weight target in grams.
         *
         * @var float|null
         */
        public ?float $lowWeightGoalInGrams = null,
        /**
         * Upper weight target in grams.
         *
         * @var float|null
         */
        public ?float $highWeightGoalInGrams = null,
        /**
         * Week number when the range belongs to a sequential plan.
         *
         * @var int|null
         */
        public ?int $weekNum = null,
        /**
         * Period over which the goal range is tracked.
         *
         * One of: SEVEN_DAYS, THIRTY_DAYS, ONE_MONTH, ANNUAL, DAILY, OPEN,
         * PERIODIC.
         *
         * @var string|null
         */
        public ?string $trackingPeriodType = null,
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
            userGoalCategory: Hydrator::string($data, 'userGoalCategory'),
            userGoalType: Hydrator::string($data, 'userGoalType'),
            startDate: Hydrator::object($data, 'startDate', ConnectDate::fromArray(...)),
            endDate: Hydrator::object($data, 'endDate', ConnectDate::fromArray(...)),
            lowWeightGoalInGrams: Hydrator::float($data, 'lowWeightGoalInGrams'),
            highWeightGoalInGrams: Hydrator::float($data, 'highWeightGoalInGrams'),
            weekNum: Hydrator::int($data, 'weekNum'),
            trackingPeriodType: Hydrator::string($data, 'trackingPeriodType'),
        );
    }
}
