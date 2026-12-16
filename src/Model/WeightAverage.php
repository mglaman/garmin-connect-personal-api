<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Average weight and body composition measurements over a date range.
 *
 * Generated from the WeightAverageDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class WeightAverage
{
    public function __construct(
        /**
         * Start date of the range for which the averages are calculated.
         * DateFormat: epoch milliseconds
         *
         * @var float|null
         */
        public ?float $from = null,
        /**
         * End date of the range for which the averages are calculated.
         * DateFormat: epoch milliseconds
         *
         * @var float|null
         */
        public ?float $until = null,
        /**
         * Average weight over the date range.
         *
         * @var float|null
         */
        public ?float $weight = null,
        /**
         * Average Body Mass Index (BMI) over the date range.
         *
         * @var float|null
         */
        public ?float $bmi = null,
        /**
         * Average body fat percentage over the date range.
         *
         * @var float|null
         */
        public ?float $bodyFat = null,
        /**
         * Average body water percentage over the date range.
         *
         * @var float|null
         */
        public ?float $bodyWater = null,
        /**
         * Average bone mass over the date range.
         *
         * @var int|null
         */
        public ?int $boneMass = null,
        /**
         * Average muscle mass over the date range.
         *
         * @var int|null
         */
        public ?int $muscleMass = null,
        /**
         * Average physique rating over the date range.
         *
         * @var int|null
         */
        public ?int $physiqueRating = null,
        /**
         * Average visceral fat over the date range.
         *
         * @var int|null
         */
        public ?int $visceralFat = null,
        /**
         * Average metabolic age over the date range.
         *
         * @var float|null
         */
        public ?float $metabolicAge = null,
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
            from: Hydrator::float($data, 'from'),
            until: Hydrator::float($data, 'until'),
            weight: Hydrator::float($data, 'weight'),
            bmi: Hydrator::float($data, 'bmi'),
            bodyFat: Hydrator::float($data, 'bodyFat'),
            bodyWater: Hydrator::float($data, 'bodyWater'),
            boneMass: Hydrator::int($data, 'boneMass'),
            muscleMass: Hydrator::int($data, 'muscleMass'),
            physiqueRating: Hydrator::int($data, 'physiqueRating'),
            visceralFat: Hydrator::int($data, 'visceralFat'),
            metabolicAge: Hydrator::float($data, 'metabolicAge'),
        );
    }
}
