<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserGoalDTO schema.
 *
 * Generated from the UserGoalDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserGoal
{
    public function __construct(
        /**
         * Category or source of the weight goal.
         *
         * One of: MY_AUTO, LEADER_AUTO, MANUAL, GROUP, MYFITNESSPAL,
         * PREGNANCY.
         *
         * @var string|null
         */
        public ?string $userGoalCategory = null,
        /**
         * Goal metric. This endpoint returns weight goals measured in grams.
         *
         * One of: WEIGHT_GRAMS.
         *
         * @var string|null
         */
        public ?string $userGoalType = null,
        /**
         * Date on which the goal becomes effective.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $startDate = null,
        /**
         * Date on which the goal ceases to be effective, when present.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $endDate = null,
        /**
         * Display name of the goal.
         *
         * @var string|null
         */
        public ?string $goalName = null,
        /**
         * Target weight in grams.
         *
         * @var float|null
         */
        public ?float $goalValue = null,
        /**
         * Date and time when the goal was last updated.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $updateDate = null,
        /**
         * Date and time when the goal was created.
         *
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $createDate = null,
        /**
         * Period over which the goal is tracked.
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
            goalName: Hydrator::string($data, 'goalName'),
            goalValue: Hydrator::float($data, 'goalValue'),
            updateDate: Hydrator::object($data, 'updateDate', ConnectDate::fromArray(...)),
            createDate: Hydrator::object($data, 'createDate', ConnectTimestamp::fromArray(...)),
            trackingPeriodType: Hydrator::string($data, 'trackingPeriodType'),
        );
    }
}
