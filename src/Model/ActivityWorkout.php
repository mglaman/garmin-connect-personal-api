<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The ActivityWorkoutDTO schema.
 *
 * Generated from the ActivityWorkoutDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ActivityWorkout
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $index = null,
        /**
         * Name of the workout performed during the activity.
         *
         * @var string|null
         */
        public ?string $workoutName = null,
        /**
         * ISO 8601 timestamp in UTC, represented without a GMT offset or
         * trailing 'Z'
         *
         * Example: '2022-08-10T09:47:59.031'.
         *
         * @var string|null
         */
        public ?string $timeCreated = null,
        /**
         * Sport the workout is intended for, such as RUNNING, CYCLING, or
         * SWIMMING.
         *
         * Example: 'RUNNING'.
         *
         * @var string|null
         */
        public ?string $sport = null,
        /**
         * Manufacturer associated with the workout, such as GARMIN.
         *
         * Example: 'GARMIN'.
         *
         * @var string|null
         */
        public ?string $manufacturer = null,
        /**
         * If the value is in the closed range 0-99, then a multisport
         * transition reset should be performed in between the legs (record a
         * multisport activity).
         *  If the value is in the closed range 100-254, then the legs
         * (sessions) should be performed as separate workouts (2 separate
         * activities but still back-to-back).
         *  If the value is 255 - the workouts were not intended to be grouped
         * (2 separate activities recorded some time on the same day, but not
         * necessarily back to back)
         *
         * @var int|null
         */
        public ?int $multisportSet = null,
        /**
         * @var list<WorkoutStep>|null
         */
        public ?array $steps = null,
        /**
         * Identifier for the adaptive coaching message associated with the
         * workout, describing its training focus or recommendation context.
         *
         * Example: 'ANAEROBIC_SPEED'.
         *
         * @var string|null
         */
        public ?string $workoutPhrase = null,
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
            index: Hydrator::int($data, 'index'),
            workoutName: Hydrator::string($data, 'workoutName'),
            timeCreated: Hydrator::string($data, 'timeCreated'),
            sport: Hydrator::string($data, 'sport'),
            manufacturer: Hydrator::string($data, 'manufacturer'),
            multisportSet: Hydrator::int($data, 'multisportSet'),
            steps: Hydrator::list($data, 'steps', WorkoutStep::fromArray(...)),
            workoutPhrase: Hydrator::string($data, 'workoutPhrase'),
        );
    }
}
