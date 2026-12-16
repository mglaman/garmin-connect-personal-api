<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * All-day summary of calories and other nutrients consumed by the user
 * on the given date.
 *
 * Generated from the ThinNutritionContentDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ThinNutritionContent
{
    public function __construct(
        /**
         * Calories/energy; given in kilocalories (kilocalorie/kcal; i.e.:
         * 4.184 kJ per kcal).
         *
         * Example: 2000.
         *
         * @var int|null
         */
        public ?int $calories = null,
        /**
         * @var float|null
         */
        public ?float $caloriesPercentage = null,
        /**
         * Total carbohydrates; given in grams (g).
         *
         * Example: 275.
         *
         * @var float|null
         */
        public ?float $carbs = null,
        /**
         * Total protein; given in grams (g).
         *
         * @var float|null
         */
        public ?float $protein = null,
        /**
         * Total fat; given in grams (g).
         *
         * @var float|null
         */
        public ?float $fat = null,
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
            calories: Hydrator::int($data, 'calories'),
            caloriesPercentage: Hydrator::float($data, 'caloriesPercentage'),
            carbs: Hydrator::float($data, 'carbs'),
            protein: Hydrator::float($data, 'protein'),
            fat: Hydrator::float($data, 'fat'),
        );
    }
}
