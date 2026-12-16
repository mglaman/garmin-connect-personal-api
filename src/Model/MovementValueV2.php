<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about movement (e.g.: steps, wheelchair pushes,
 * floors ascended/descended).
 *
 * Generated from the MovementValueV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MovementValueV2
{
    public function __construct(
        /**
         * User's daily goal for this type of movement.
         *
         * Example: 10000.
         *
         * @var int|null
         */
        public ?int $goal = null,
        /**
         * Actual value for this type of movement for the day.
         *
         * Example: 5000.
         *
         * @var int|null
         */
        public ?int $value = null,
        /**
         * The distance traveled for the day as part of this type of movement.
         * Given in meters.
         *
         * Example: 3810.
         *
         * @var float|null
         */
        public ?float $distanceInMeters = null,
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
            goal: Hydrator::int($data, 'goal'),
            value: Hydrator::int($data, 'value'),
            distanceInMeters: Hydrator::float($data, 'distanceInMeters'),
        );
    }
}
