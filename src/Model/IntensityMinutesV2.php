<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about intensity minutes.
 *
 * Generated from the IntensityMinutesV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class IntensityMinutesV2
{
    public function __construct(
        /**
         * User's weekly intensity minutes goal.
         *
         * Example: 150.
         *
         * @var int|null
         */
        public ?int $goal = null,
        /**
         * Moderate intensity minutes for the day.
         *
         * Example: 30.
         *
         * @var int|null
         */
        public ?int $moderate = null,
        /**
         * Vigorous intensity minutes for the day.
         *
         * Example: 15.
         *
         * @var int|null
         */
        public ?int $vigorous = null,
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
            moderate: Hydrator::int($data, 'moderate'),
            vigorous: Hydrator::int($data, 'vigorous'),
        );
    }
}
