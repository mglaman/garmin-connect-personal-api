<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The recommended weight gain range for a given week of pregnancy.
 *
 * Generated from the WeightGoalRangeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class WeightGoalRange
{
    public function __construct(
        /**
         * The upper bound of the recommended weight gain, in grams.
         *
         * @var float|null
         */
        public ?float $highWeightGoalInGrams = null,
        /**
         * The lower bound of the recommended weight gain, in grams.
         *
         * @var float|null
         */
        public ?float $lowWeightGoalInGrams = null,
        /**
         * The pregnancy week number this weight goal range applies to.
         *
         * @var int|null
         */
        public ?int $weekNum = null,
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
            highWeightGoalInGrams: Hydrator::float($data, 'highWeightGoalInGrams'),
            lowWeightGoalInGrams: Hydrator::float($data, 'lowWeightGoalInGrams'),
            weekNum: Hydrator::int($data, 'weekNum'),
        );
    }
}
