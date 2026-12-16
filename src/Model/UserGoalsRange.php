<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserGoalsRangeDTO schema.
 *
 * Generated from the UserGoalsRangeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserGoalsRange
{
    public function __construct(
        /**
         * Individual effective weight goal records.
         *
         * @var list<UserGoal>|null
         */
        public ?array $userGoals = null,
        /**
         * Effective low/high weight goal ranges.
         *
         * @var list<UserGoalHighLowRange>|null
         */
        public ?array $userGoalRanges = null,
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
            userGoals: Hydrator::list($data, 'userGoals', UserGoal::fromArray(...)),
            userGoalRanges: Hydrator::list($data, 'userGoalRanges', UserGoalHighLowRange::fromArray(...)),
        );
    }
}
