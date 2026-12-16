<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Represents a user's weight and body composition measurements for a
 * date.
 *
 * Generated from the DateWeightDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DateWeight
{
    public function __construct(
        /**
         * User's local date associated with the weight measurement. Format:
         * epoch milliseconds
         *
         * @var float|null
         */
        public ?float $date = null,
        /**
         * User's Local Calendar date associated with the weight measurement.
         * DateFormat: yyyy-MM-dd
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * Weight measurement in kilograms.
         *
         * @var float|null
         */
        public ?float $weight = null,
        /**
         * Body mass index measurement.
         *
         * @var float|null
         */
        public ?float $bmi = null,
        /**
         * Body fat measurement.
         *
         * @var float|null
         */
        public ?float $bodyFat = null,
        /**
         * Body water measurement.
         *
         * @var float|null
         */
        public ?float $bodyWater = null,
        /**
         * Bone mass measurement.
         *
         * @var int|null
         */
        public ?int $boneMass = null,
        /**
         * Muscle mass measurement.
         *
         * @var int|null
         */
        public ?int $muscleMass = null,
        /**
         * Physique rating.
         *
         * @var int|null
         */
        public ?int $physiqueRating = null,
        /**
         * Visceral fat measurement.
         *
         * @var int|null
         */
        public ?int $visceralFat = null,
        /**
         * Metabolic age measurement.
         *
         * @var float|null
         */
        public ?float $metabolicAge = null,
        /**
         * GMT timestamp of the weight measurement. DateFormat: epoch
         * milliseconds
         *
         * @var float|null
         */
        public ?float $timestampGMT = null,
        /**
         * Difference from the previous weight measurement.
         *
         * @var float|null
         */
        public ?float $weightDelta = null,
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
            date: Hydrator::float($data, 'date'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            weight: Hydrator::float($data, 'weight'),
            bmi: Hydrator::float($data, 'bmi'),
            bodyFat: Hydrator::float($data, 'bodyFat'),
            bodyWater: Hydrator::float($data, 'bodyWater'),
            boneMass: Hydrator::int($data, 'boneMass'),
            muscleMass: Hydrator::int($data, 'muscleMass'),
            physiqueRating: Hydrator::int($data, 'physiqueRating'),
            visceralFat: Hydrator::int($data, 'visceralFat'),
            metabolicAge: Hydrator::float($data, 'metabolicAge'),
            timestampGMT: Hydrator::float($data, 'timestampGMT'),
            weightDelta: Hydrator::float($data, 'weightDelta'),
        );
    }
}
