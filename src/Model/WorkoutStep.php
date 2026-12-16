<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * An individual step or repeat instruction in the activity's
 * structured workout. Describes when the step ends, its training
 * target, and optional exercise details. Numeric duration and target
 * values must be interpreted together with their type identifiers.
 *
 * Generated from the WorkoutStepDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class WorkoutStep
{
    public function __construct(
        /**
         * Zero-based index identifying the step within the workout. Repeat
         * instructions use these indices to identify the step to return to.
         *
         * Example: 0.
         *
         * @var int|null
         */
        public ?int $stepIndex = null,
        /**
         * Name of the workout step, when supplied. May be null or blank.
         *
         * Example: 'Warm up'.
         *
         * @var string|null
         */
        public ?string $name = null,
        /**
         * Role or effort classification of the step, such as ACTIVE, WARMUP,
         * COOLDOWN, REST, or RECOVERY.
         *
         * Example: 'WARMUP'.
         *
         * @var string|null
         */
        public ?string $intensity = null,
        /**
         * Condition that ends the step, such as TIME, DISTANCE, REPS,
         * HR_LESS_THAN, HR_GREATER_THAN, OPEN for no fixed duration, and
         * REPEAT_UNTIL_STEPS_CMPLT for a repeat group.
         *
         * Example: 'TIME'.
         *
         * @var string|null
         */
        public ?string $durationType = null,
        /**
         * Value for the step's end condition: seconds for TIME, meters for
         * DISTANCE, or repetition count for REPS. For repeat instructions,
         * this is the stepIndex to return to, not elapsed time. Heart-rate
         * thresholds use percentage of maximum heart rate or bpm + 100; power
         * thresholds use percentage of functional threshold power (FTP) or
         * watts + 1000.
         *
         * Example: 300.
         *
         * @var float|null
         */
        public ?float $durationValue = null,
        /**
         * Training target for the step, returned as an uppercase identifier
         * such as HEART_RATE, SPEED, CADENCE, POWER, or SWIM_STROKE. OPEN
         * indicates no specific target. Repeat instructions are interpreted
         * using durationType instead.
         *
         * Example: 'HEART_RATE'.
         *
         * @var string|null
         */
        public ?string $targetType = null,
        /**
         * Target selector whose meaning depends on the step type. For speed,
         * heart-rate, cadence, or power zones, 0 selects a custom range
         * defined by targetValueLow and targetValueHigh; a nonzero value
         * selects a zone. For REPEAT_UNTIL_STEPS_CMPLT, this is the repeat
         * count; other repeat types use it as their stopping threshold, such
         * as seconds for REPEAT_UNTIL_TIME or meters for
         * REPEAT_UNTIL_DISTANCE.
         *
         * Example: 0.
         *
         * @var float|null
         */
        public ?float $targetValue = null,
        /**
         * Lower bound of a custom target range. Speed is in meters per second.
         * Heart rate uses percentage of maximum heart rate or bpm + 100 (250
         * means 150 bpm). Power uses percentage of FTP or watts + 1000.
         * Cadence is in revolutions per minute, or steps per minute for
         * running workouts.
         *
         * Example: 250.
         *
         * @var float|null
         */
        public ?float $targetValueLow = null,
        /**
         * Upper bound of a custom target range, using the same units and
         * encoding as targetValueLow. For a heart-rate target, 270 represents
         * 170 bpm.
         *
         * Example: 270.
         *
         * @var float|null
         */
        public ?float $targetValueHigh = null,
        /**
         * Free-text instructions or notes associated with the step.
         *
         * Example: 'Maintain a steady effort.'.
         *
         * @var string|null
         */
        public ?string $notes = null,
        /**
         * Equipment associated with the step, returned as an uppercase
         * identifier such as NONE, SWIM_FINS, SWIM_KICKBOARD, or
         * SWIM_PULL_BUOY.
         *
         * Example: 'SWIM_KICKBOARD'.
         *
         * @var string|null
         */
        public ?string $equipmentType = null,
        /**
         * Exercise category associated with the step, returned as an uppercase
         * identifier such as BENCH_PRESS. Used with exerciseName to identify a
         * specific exercise.
         *
         * Example: 'BENCH_PRESS'.
         *
         * @var string|null
         */
        public ?string $exerciseCategory = null,
        /**
         * Specific exercise within exerciseCategory, returned as an uppercase
         * identifier rather than localized display text.
         *
         * Example: 'BARBELL_BENCH_PRESS'.
         *
         * @var string|null
         */
        public ?string $exerciseName = null,
        /**
         * Exercise weight, in kilograms, when available. The numeric value
         * remains in kilograms regardless of weightDisplayUnit.
         *
         * Example: 20.
         *
         * @var float|null
         */
        public ?float $exerciseWeightValue = null,
        /**
         * Preferred unit for displaying exerciseWeightValue, returned as an
         * uppercase identifier such as KILOGRAM or POUND. Does not change the
         * unit of the returned numeric weight.
         *
         * Example: 'KILOGRAM'.
         *
         * @var string|null
         */
        public ?string $weightDisplayUnit = null,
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
            stepIndex: Hydrator::int($data, 'stepIndex'),
            name: Hydrator::string($data, 'name'),
            intensity: Hydrator::string($data, 'intensity'),
            durationType: Hydrator::string($data, 'durationType'),
            durationValue: Hydrator::float($data, 'durationValue'),
            targetType: Hydrator::string($data, 'targetType'),
            targetValue: Hydrator::float($data, 'targetValue'),
            targetValueLow: Hydrator::float($data, 'targetValueLow'),
            targetValueHigh: Hydrator::float($data, 'targetValueHigh'),
            notes: Hydrator::string($data, 'notes'),
            equipmentType: Hydrator::string($data, 'equipmentType'),
            exerciseCategory: Hydrator::string($data, 'exerciseCategory'),
            exerciseName: Hydrator::string($data, 'exerciseName'),
            exerciseWeightValue: Hydrator::float($data, 'exerciseWeightValue'),
            weightDisplayUnit: Hydrator::string($data, 'weightDisplayUnit'),
        );
    }
}
