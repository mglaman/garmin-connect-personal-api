<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Summary of a user's menstrual cycle information.
 *
 * Generated from the MenstrualCycleSummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MenstrualCycleSummary
{
    public function __construct(
        /**
         * Menstrual cycle analysis data.
         *
         * @var MenstrualCycleAnalysis|null
         */
        public ?MenstrualCycleAnalysis $analysis = null,
        /**
         * Identifier of the current cycle phase (e.g. menstrual, follicular,
         * ovulation, luteal).
         *
         * @var int|null
         */
        public ?int $currentPhase = null,
        /**
         * The type of cycle recorded.
         *
         * @var string|null
         */
        public ?string $cycleType = null,
        /**
         * The day number within the current cycle.
         *
         * @var int|null
         */
        public ?int $dayInCycle = null,
        /**
         * Number of days remaining until the cycle transitions to its next
         * phase.
         *
         * @var int|null
         */
        public ?int $daysUntilNextPhase = null,
        /**
         * The actual or recorded delivery date, if this cycle corresponds to a
         * pregnancy.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $deliveryDate = null,
        /**
         * The estimated due date for pregnancy, if this cycle corresponds to a
         * pregnancy.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $dueDate = null,
        /**
         * Modulus value used to select which rotating educational content to
         * display to the user.
         *
         * @var int|null
         */
        public ?int $educationContentMod = null,
        /**
         * The date the cycle ended.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $endDate = null,
        /**
         * @var string|null
         */
        public ?string $feedbackPhrase = null,
        /**
         * @var int|null
         */
        public ?int $fertileWindowStart = null,
        /**
         * Indicates whether skin temperature data influenced the menstrual
         * cycle tracking (MCT) calculations.
         *
         * @var bool|null
         */
        public ?bool $isSkinTempMct = null,
        /**
         * The total length, in days, of the current cycle phase.
         *
         * @var int|null
         */
        public ?int $lengthOfCurrentPhase = null,
        /**
         * The total length, in days, of the fertile window.
         *
         * @var int|null
         */
        public ?int $lengthOfFertileWindow = null,
        /**
         * The day in the cycle on which the luteal phase begins.
         *
         * @var int|null
         */
        public ?int $lutealPhaseStart = null,
        /**
         * The current week number of pregnancy.
         *
         * @var int|null
         */
        public ?int $numberOfWeek = null,
        /**
         * List of cycles that overlap with this one.
         *
         * @var list<OverlapCycle>|null
         */
        public ?array $overlapCycleList = null,
        /**
         * @var int|null
         */
        public ?int $periodLength = null,
        /**
         * Indicates whether this cycle is a predicted cycle rather than a
         * logged one.
         *
         * @var bool|null
         */
        public ?bool $predictedCycle = null,
        /**
         * The predicted total length, in days, of this cycle.
         *
         * @var int|null
         */
        public ?int $predictedCycleLength = null,
        /**
         * The predicted date of ovulation for this cycle.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $predictedOvulationDate = null,
        /**
         * Indicates whether this cycle represents a pregnancy rather than a
         * regular menstrual cycle.
         *
         * @var bool|null
         */
        public ?bool $pregnancyCycle = null,
        /**
         * @var ConnectDate|null
         */
        public ?ConnectDate $startDate = null,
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
            analysis: Hydrator::object($data, 'analysis', MenstrualCycleAnalysis::fromArray(...)),
            currentPhase: Hydrator::int($data, 'currentPhase'),
            cycleType: Hydrator::string($data, 'cycleType'),
            dayInCycle: Hydrator::int($data, 'dayInCycle'),
            daysUntilNextPhase: Hydrator::int($data, 'daysUntilNextPhase'),
            deliveryDate: Hydrator::object($data, 'deliveryDate', ConnectDate::fromArray(...)),
            dueDate: Hydrator::object($data, 'dueDate', ConnectDate::fromArray(...)),
            educationContentMod: Hydrator::int($data, 'educationContentMod'),
            endDate: Hydrator::object($data, 'endDate', ConnectDate::fromArray(...)),
            feedbackPhrase: Hydrator::string($data, 'feedbackPhrase'),
            fertileWindowStart: Hydrator::int($data, 'fertileWindowStart'),
            isSkinTempMct: Hydrator::bool($data, 'isSkinTempMct'),
            lengthOfCurrentPhase: Hydrator::int($data, 'lengthOfCurrentPhase'),
            lengthOfFertileWindow: Hydrator::int($data, 'lengthOfFertileWindow'),
            lutealPhaseStart: Hydrator::int($data, 'lutealPhaseStart'),
            numberOfWeek: Hydrator::int($data, 'numberOfWeek'),
            overlapCycleList: Hydrator::list($data, 'overlapCycleList', OverlapCycle::fromArray(...)),
            periodLength: Hydrator::int($data, 'periodLength'),
            predictedCycle: Hydrator::bool($data, 'predictedCycle'),
            predictedCycleLength: Hydrator::int($data, 'predictedCycleLength'),
            predictedOvulationDate: Hydrator::object($data, 'predictedOvulationDate', ConnectDate::fromArray(...)),
            pregnancyCycle: Hydrator::bool($data, 'pregnancyCycle'),
            startDate: Hydrator::object($data, 'startDate', ConnectDate::fromArray(...)),
        );
    }
}
