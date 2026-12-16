<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The MinimalSplitSummaryDTO schema.
 *
 * Generated from the MinimalSplitSummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MinimalSplitSummary
{
    public function __construct(
        /**
         * Number of splits represented by this summary
         *
         * @var int|null
         */
        public ?int $noOfSplits = null,
        /**
         * Maximum grade value and its grading scale for the split
         *
         * @var GradeValue|null
         */
        public ?GradeValue $maxGradeValue = null,
        /**
         * The total ascent for the split, in meters
         *
         * @var float|null
         */
        public ?float $totalAscent = null,
        /**
         * The duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $duration = null,
        /**
         * Identifies the activity feature represented by the split's data,
         * such as an interval, climb, or dive.
         *
         * One of: PACE_PRO_SPLIT, ASCENT_SPLIT, DESCENT_SPLIT,
         * INTERVAL_ACTIVE, INTERVAL_REST, INTERVAL_WARMUP, INTERVAL_COOLDOWN,
         * INTERVAL_RECOVERY, INTERVAL_OTHER, CLIMB_ACTIVE, CLIMB_REST,
         * SURF_ACTIVE, RUN_ACTIVE, RUN_REST, WORKOUT_ROUND, LIVE_EVENT_SPLIT,
         * POWER_GUIDANCE_SPLIT, RWD_RUN, RWD_WALK, CLIMB_PRO_CYCLING_CLIMB,
         * CLIMB_PRO_CYCLING_CLIMB_SECTION, WINDSURF_ACTIVE, RWD_STAND,
         * TRANSITION, SWIM_STRAIGHTNESS, ROUND_ACTIVE, ROUND_REST,
         * SKI_LIFT_SPLIT, SKI_RUN_SPLIT, OBSTACLE, CYCLING_GROUP_RIDE, DIVE,
         * DIVE_SECTION, SURFACE_TYPE_UNPAVED, DYNAMIC_APNEA_DIVE,
         * DYNAMIC_APNEA_STA, DYNAMIC_APNEA_REST, MARKER_MILE,
         * MARKER_KILOMETER, MARKER_HALF_MARATHON, MARKER_MANUAL,
         * SURFACE_TYPE_PAVED, TIMING_GATE, TIMING_RUN,
         * VIRTUAL_ACTIVITY_SECTION, DOWNHILL_RUN, DOWNHILL_LIFT,
         * SKI_RUN_SPLIT_SECTION, PROVISIONAL_END, TRAIL_DIFFICULTY_SECTION,
         * SHOT_TIMER_SET, SHOT_TIMER_SHOT, DYNAMIC_APNEA_BREATHEUP,
         * DYNAMIC_APNEA_SURFACE, MARKER_5K, PACK_WEIGHT, INTERVAL_WALK,
         * DANCE_ACTIVE, DANCE_REST.
         *
         * @var string|null
         */
        public ?string $splitType = null,
        /**
         * Number of climbing routes completed in the split
         *
         * @var int|null
         */
        public ?int $numClimbSends = null,
        /**
         * The maximum elevation gain for the split, in meters
         *
         * @var float|null
         */
        public ?float $maxElevationGain = null,
        /**
         * The average elevation gain for the split, in meters
         *
         * @var float|null
         */
        public ?float $averageElevationGain = null,
        /**
         * The maximum distance for the split, in meters
         *
         * @var int|null
         */
        public ?int $maxDistance = null,
        /**
         * Same as maxDistance, but without precision loss, in meters
         *
         * @var float|null
         */
        public ?float $maxDistanceWithPrecision = null,
        /**
         * The distance for the split, in meters
         *
         * @var float|null
         */
        public ?float $distance = null,
        /**
         * The average speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $averageSpeed = null,
        /**
         * The maximum speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $maxSpeed = null,
        /**
         * Activity mode associated with the split
         *
         * One of: ADVANCED, SIMPLE.
         *
         * @var string|null
         */
        public ?string $mode = null,
        /**
         * Number of falls recorded in the split
         *
         * @var int|null
         */
        public ?int $numFalls = null,
        /**
         * The average stress across all active rounds
         *
         * @var float|null
         */
        public ?float $avgStress = null,
        /**
         * The average stress for winning rounds only
         *
         * @var float|null
         */
        public ?float $avgStressWin = null,
        /**
         * The average stress for losing rounds only
         *
         * @var float|null
         */
        public ?float $avgStressLoss = null,
        /**
         * The average stress for draw rounds only
         *
         * @var float|null
         */
        public ?float $avgStressDraw = null,
        /**
         * The number of games won
         *
         * @var int|null
         */
        public ?int $gamesWon = null,
        /**
         * The number of games not won
         *
         * @var int|null
         */
        public ?int $gamesNotWon = null,
        /**
         * The average games won
         *
         * @var float|null
         */
        public ?float $gamesAverageWon = null,
        /**
         * The elevation loss for the split, in meters
         *
         * @var float|null
         */
        public ?float $elevationLoss = null,
        /**
         * The maximum pack weight for the split, in grams
         *
         * @var int|null
         */
        public ?int $maxPackWeight = null,
        /**
         * The average pack weight for the split, in grams
         *
         * @var int|null
         */
        public ?int $avgPackWeight = null,
        /**
         * The maximum duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $maxDuration = null,
        /**
         * Average reaction time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $avgReactionTime = null,
        /**
         * Minimum reaction time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $minReactionTime = null,
        /**
         * Average distance required to reach maximum speed in the split, in
         * meters
         *
         * @var float|null
         */
        public ?float $avgDistanceToMaxSpeed = null,
        /**
         * Average step frequency during the split, in steps per minute
         *
         * @var float|null
         */
        public ?float $avgStepFrequency = null,
        /**
         * Maximum step frequency value for the split
         *
         * @var float|null
         */
        public ?float $maxStepFrequency = null,
        /**
         * Average step length for the split, in meters
         *
         * @var float|null
         */
        public ?float $avgStepLength = null,
        /**
         * The vertical ratio for the split
         *
         * @var float|null
         */
        public ?float $verticalRatio = null,
        /**
         * The vertical oscillation for the split, in centimeters
         *
         * @var float|null
         */
        public ?float $verticalOscillation = null,
        /**
         * The average ground contact balance left for the split
         *
         * @var float|null
         */
        public ?float $avgGroundContactBalanceLeft = null,
        /**
         * The average ground contact time for the split, in milliseconds
         *
         * @var float|null
         */
        public ?float $avgGroundContactTime = null,
        /**
         * Average stance-time percentage for the split
         *
         * @var float|null
         */
        public ?float $avgStanceTimePercent = null,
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
            noOfSplits: Hydrator::int($data, 'noOfSplits'),
            maxGradeValue: Hydrator::object($data, 'maxGradeValue', GradeValue::fromArray(...)),
            totalAscent: Hydrator::float($data, 'totalAscent'),
            duration: Hydrator::float($data, 'duration'),
            splitType: Hydrator::string($data, 'splitType'),
            numClimbSends: Hydrator::int($data, 'numClimbSends'),
            maxElevationGain: Hydrator::float($data, 'maxElevationGain'),
            averageElevationGain: Hydrator::float($data, 'averageElevationGain'),
            maxDistance: Hydrator::int($data, 'maxDistance'),
            maxDistanceWithPrecision: Hydrator::float($data, 'maxDistanceWithPrecision'),
            distance: Hydrator::float($data, 'distance'),
            averageSpeed: Hydrator::float($data, 'averageSpeed'),
            maxSpeed: Hydrator::float($data, 'maxSpeed'),
            mode: Hydrator::string($data, 'mode'),
            numFalls: Hydrator::int($data, 'numFalls'),
            avgStress: Hydrator::float($data, 'avgStress'),
            avgStressWin: Hydrator::float($data, 'avgStressWin'),
            avgStressLoss: Hydrator::float($data, 'avgStressLoss'),
            avgStressDraw: Hydrator::float($data, 'avgStressDraw'),
            gamesWon: Hydrator::int($data, 'gamesWon'),
            gamesNotWon: Hydrator::int($data, 'gamesNotWon'),
            gamesAverageWon: Hydrator::float($data, 'gamesAverageWon'),
            elevationLoss: Hydrator::float($data, 'elevationLoss'),
            maxPackWeight: Hydrator::int($data, 'maxPackWeight'),
            avgPackWeight: Hydrator::int($data, 'avgPackWeight'),
            maxDuration: Hydrator::float($data, 'maxDuration'),
            avgReactionTime: Hydrator::float($data, 'avgReactionTime'),
            minReactionTime: Hydrator::float($data, 'minReactionTime'),
            avgDistanceToMaxSpeed: Hydrator::float($data, 'avgDistanceToMaxSpeed'),
            avgStepFrequency: Hydrator::float($data, 'avgStepFrequency'),
            maxStepFrequency: Hydrator::float($data, 'maxStepFrequency'),
            avgStepLength: Hydrator::float($data, 'avgStepLength'),
            verticalRatio: Hydrator::float($data, 'verticalRatio'),
            verticalOscillation: Hydrator::float($data, 'verticalOscillation'),
            avgGroundContactBalanceLeft: Hydrator::float($data, 'avgGroundContactBalanceLeft'),
            avgGroundContactTime: Hydrator::float($data, 'avgGroundContactTime'),
            avgStanceTimePercent: Hydrator::float($data, 'avgStanceTimePercent'),
        );
    }
}
