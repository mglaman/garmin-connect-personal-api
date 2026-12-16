<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Combined view of a single day's menstrual cycle log, overall cycle
 * summary, and pregnancy weight goals.
 *
 * Generated from the DetailedMenstrualCycleDayDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DetailedMenstrualCycleDay
{
    public function __construct(
        /**
         * The user's logged data for this specific day.
         *
         * @var DailyMenstrualCycleLog|null
         */
        public ?DailyMenstrualCycleLog $dayLog = null,
        /**
         * The menstrual cycle summary covering this day.
         *
         * @var MenstrualCycleSummary|null
         */
        public ?MenstrualCycleSummary $daySummary = null,
        /**
         * The recommended weight goal range for the current pregnancy week, if
         * applicable.
         *
         * @var WeightGoalRange|null
         */
        public ?WeightGoalRange $weightGoals = null,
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
            dayLog: Hydrator::object($data, 'dayLog', DailyMenstrualCycleLog::fromArray(...)),
            daySummary: Hydrator::object($data, 'daySummary', MenstrualCycleSummary::fromArray(...)),
            weightGoals: Hydrator::object($data, 'weightGoals', WeightGoalRange::fromArray(...)),
        );
    }
}
