<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Wrapper containing all nutrition contents tracked by a particular
 * food, meal, or date.
 *
 * Generated from the NutritionContentDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class NutritionContent
{
    public function __construct(
        /**
         * Total added sugars; given in grams (g).
         *
         * Example: 50.
         *
         * @var float|null
         */
        public ?float $addedSugars = null,
        /**
         * Calcium; given in milligrams (mg).
         *
         * Example: 1.3.
         *
         * @var float|null
         */
        public ?float $calcium = null,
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
         * Total carbohydrates; given in grams (g).
         *
         * Example: 275.
         *
         * @var float|null
         */
        public ?float $carbs = null,
        /**
         * Cholesterol; given in milligrams (mg).
         *
         * Example: 63.
         *
         * @var float|null
         */
        public ?float $cholesterol = null,
        /**
         * Total fat; given in grams (g).
         *
         * Example: 78.
         *
         * @var float|null
         */
        public ?float $fat = null,
        /**
         * Dietary fiber; given in grams (g).
         *
         * Example: 28.
         *
         * @var float|null
         */
        public ?float $fiber = null,
        /**
         * Iron; given in milligrams (mg).
         *
         * Example: 0.018.
         *
         * @var float|null
         */
        public ?float $iron = null,
        /**
         * Monounsaturated fat; given in grams (g).
         *
         * Example: 22.
         *
         * @var float|null
         */
        public ?float $monounsaturatedFat = null,
        /**
         * Total units.
         *
         * Example: 2.
         *
         * @var float|null
         */
        public ?float $numberOfUnits = null,
        /**
         * Polyunsaturated fat; given in grams (g).
         *
         * Example: 16.
         *
         * @var float|null
         */
        public ?float $polyunsaturatedFat = null,
        /**
         * Potassium; given in milligrams (mg).
         *
         * Example: 47.
         *
         * @var float|null
         */
        public ?float $potassium = null,
        /**
         * Protein; given in grams (g).
         *
         * Example: 50.
         *
         * @var float|null
         */
        public ?float $protein = null,
        /**
         * Saturated fat; given in grams (g).
         *
         * Example: 20.
         *
         * @var float|null
         */
        public ?float $saturatedFat = null,
        /**
         * Serving ID representing unique serving for a food.There can be
         * multiple servings for same food.
         *
         * Example: '34534'.
         *
         * @var string|null
         */
        public ?string $servingId = null,
        /**
         * Serving unit of the food.
         *
         * Example: 'piece or g or cup'.
         *
         * @var string|null
         */
        public ?string $servingUnit = null,
        /**
         * Sodium; given in milligrams (mg).
         *
         * Example: 2.3.
         *
         * @var float|null
         */
        public ?float $sodium = null,
        /**
         * Total sugars; given in grams (g).
         *
         * Example: 50.
         *
         * @var float|null
         */
        public ?float $sugar = null,
        /**
         * Trans fat; given in grams (g).
         *
         * Example: 2.
         *
         * @var float|null
         */
        public ?float $transFat = null,
        /**
         * Indicates if the unit has a serving size defined.
         *
         * Example: true.
         *
         * @var bool|null
         */
        public ?bool $unitHasServing = null,
        /**
         * Vitamin A; given in micrograms (mcg).
         *
         * Example: 62.
         *
         * @var float|null
         */
        public ?float $vitaminA = null,
        /**
         * Vitamin C; given in milligrams (mg).
         *
         * Example: 0.09.
         *
         * @var float|null
         */
        public ?float $vitaminC = null,
        /**
         * Vitamin D; given in micrograms (mcg).
         *
         * Example: 3.
         *
         * @var float|null
         */
        public ?float $vitaminD = null,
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
            addedSugars: Hydrator::float($data, 'addedSugars'),
            calcium: Hydrator::float($data, 'calcium'),
            calories: Hydrator::int($data, 'calories'),
            carbs: Hydrator::float($data, 'carbs'),
            cholesterol: Hydrator::float($data, 'cholesterol'),
            fat: Hydrator::float($data, 'fat'),
            fiber: Hydrator::float($data, 'fiber'),
            iron: Hydrator::float($data, 'iron'),
            monounsaturatedFat: Hydrator::float($data, 'monounsaturatedFat'),
            numberOfUnits: Hydrator::float($data, 'numberOfUnits'),
            polyunsaturatedFat: Hydrator::float($data, 'polyunsaturatedFat'),
            potassium: Hydrator::float($data, 'potassium'),
            protein: Hydrator::float($data, 'protein'),
            saturatedFat: Hydrator::float($data, 'saturatedFat'),
            servingId: Hydrator::string($data, 'servingId'),
            servingUnit: Hydrator::string($data, 'servingUnit'),
            sodium: Hydrator::float($data, 'sodium'),
            sugar: Hydrator::float($data, 'sugar'),
            transFat: Hydrator::float($data, 'transFat'),
            unitHasServing: Hydrator::bool($data, 'unitHasServing'),
            vitaminA: Hydrator::float($data, 'vitaminA'),
            vitaminC: Hydrator::float($data, 'vitaminC'),
            vitaminD: Hydrator::float($data, 'vitaminD'),
        );
    }
}
