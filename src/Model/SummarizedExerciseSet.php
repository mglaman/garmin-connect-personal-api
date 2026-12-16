<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SummarizedExerciseSet schema.
 *
 * Generated from the SummarizedExerciseSet schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SummarizedExerciseSet
{
    public function __construct(
        /**
         * The category associated with the exercise set
         *
         * @var string|null
         */
        public ?string $category = null,
        /**
         * The sub category associated with the exercise set
         *
         * @var string|null
         */
        public ?string $subCategory = null,
        /**
         * The number of reps for the exercise set
         *
         * @var int|null
         */
        public ?int $reps = null,
        /**
         * Exercise volume, calculated as weight in grams multiplied by
         * repetitions and summed across the exercise sets
         *
         * @var int|null
         */
        public ?int $volume = null,
        /**
         * The duration for the exercise set, in milliseconds
         *
         * @var float|null
         */
        public ?float $duration = null,
        /**
         * The number of sets for the exercise set
         *
         * @var int|null
         */
        public ?int $sets = null,
        /**
         * Maximum weight lifted in the exercise set, in grams
         *
         * @var int|null
         */
        public ?int $maxWeight = null,
        /**
         * Peak power recorded for the exercise set, in watts
         *
         * @var float|null
         */
        public ?float $peakPower = null,
        /**
         * Mean concentric movement velocity, in centimeters per millisecond
         *
         * @var float|null
         */
        public ?float $concentricMeanVelocity = null,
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
            category: Hydrator::string($data, 'category'),
            subCategory: Hydrator::string($data, 'subCategory'),
            reps: Hydrator::int($data, 'reps'),
            volume: Hydrator::int($data, 'volume'),
            duration: Hydrator::float($data, 'duration'),
            sets: Hydrator::int($data, 'sets'),
            maxWeight: Hydrator::int($data, 'maxWeight'),
            peakPower: Hydrator::float($data, 'peakPower'),
            concentricMeanVelocity: Hydrator::float($data, 'concentricMeanVelocity'),
        );
    }
}
