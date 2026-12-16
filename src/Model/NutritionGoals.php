<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The portion of the daily nutrition goals that have been allocated.
 *
 * Generated from the NutritionGoalsDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class NutritionGoals
{
    public function __construct(
        /**
         * Adjusted Daily goal for consumed calories/energy, this includes
         * active calories; given in kilogram calories (kilocalorie/kcal; i.e.:
         * 4.184 kJ per kcal).
         *
         * @var int|null
         */
        public ?int $adjustedCalories = null,
        /**
         * Adjusted Daily goal for consumed carbohydrates, this includes
         * additional carbs added to the base carbs goal, proportional to the
         * additional active calories that were added to adjustedCalories;
         * given in grams (g).
         *
         * @var float|null
         */
        public ?float $adjustedCarbs = null,
        /**
         * Adjusted Daily goal for consumed fat, this includes additional fat
         * added to the base fat goal, proportional to the additional active
         * calories that were added to adjustedCalories; given in grams (g).
         *
         * @var float|null
         */
        public ?float $adjustedFat = null,
        /**
         * Adjusted Daily goal for consumed protein, this includes additional
         * protein added to the base protein goal, proportional to the
         * additional active calories that were added to adjustedCalories;
         * given in grams (g).
         *
         * @var float|null
         */
        public ?float $adjustedProtein = null,
        /**
         * Daily goal for consumed calories/energy; given in kilogram calories
         * (kilocalorie/kcal; i.e.: 4.184 kJ per kcal).
         *
         * @var int|null
         */
        public ?int $calories = null,
        /**
         * Daily goal for consumed carbohydrates; given in grams (g).
         *
         * @var float|null
         */
        public ?float $carbs = null,
        /**
         * Daily goal for consumed fat; given in grams (g).
         *
         * @var float|null
         */
        public ?float $fat = null,
        /**
         * Daily goal for consumed protein; given in grams (g).
         *
         * @var float|null
         */
        public ?float $protein = null,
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
            adjustedCalories: Hydrator::int($data, 'adjustedCalories'),
            adjustedCarbs: Hydrator::float($data, 'adjustedCarbs'),
            adjustedFat: Hydrator::float($data, 'adjustedFat'),
            adjustedProtein: Hydrator::float($data, 'adjustedProtein'),
            calories: Hydrator::int($data, 'calories'),
            carbs: Hydrator::float($data, 'carbs'),
            fat: Hydrator::float($data, 'fat'),
            protein: Hydrator::float($data, 'protein'),
        );
    }
}
