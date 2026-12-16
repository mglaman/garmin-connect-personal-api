<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The StepsDailyStatDTO schema.
 *
 * Generated from the StepsDailyStatDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class StepsDailyStat
{
    public function __construct(
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * Total steps taken for the day
         *
         * @var int|null
         */
        public ?int $totalSteps = null,
        /**
         * Total step distance in meters
         *
         * @var int|null
         */
        public ?int $totalDistance = null,
        /**
         * User's step goal for the day
         *
         * @var int|null
         */
        public ?int $stepGoal = null,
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
            calendarDate: Hydrator::string($data, 'calendarDate'),
            totalSteps: Hydrator::int($data, 'totalSteps'),
            totalDistance: Hydrator::int($data, 'totalDistance'),
            stepGoal: Hydrator::int($data, 'stepGoal'),
        );
    }
}
