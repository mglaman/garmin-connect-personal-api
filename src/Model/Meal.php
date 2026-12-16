<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Defines a meal (e.g.: breakfast, lunch, dinner, etc.).
 *
 * Generated from the MealDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class Meal
{
    public function __construct(
        /**
         * This is the default name for each meal. Some meals might have their
         * name changed, this allows you to get it's original name.This will
         * ONLY be populated for the GET meals/{date}, PUT meals/{date}, GET
         * meals/range, and GET metadata endpoint
         *
         * Example: 'BREAKFAST'.
         *
         * @var string|null
         */
        public ?string $defaultMealName = null,
        /**
         * Used to define sort ordering for meal lists; lower numbers will
         * appear earlier, with ties being resolved by sorting alphabetically
         * using the mealName. Meals with no sortIndex will be shown last.
         *
         * Example: 2.
         *
         * @var int|null
         */
        public ?int $displayOrder = null,
        /**
         * @var LocalTime|null
         */
        public ?LocalTime $endTime = null,
        /**
         * @var NutritionGoals|null
         */
        public ?NutritionGoals $goals = null,
        /**
         * Meal ID representing unique Id.
         *
         * Example: 12345.
         *
         * @var int|null
         */
        public ?int $mealId = null,
        /**
         * The index of this meal within the complete list of meals belonging
         * to the current user. The index should remain the same over the
         * lifespan of the meal, and this value should be unique across meals
         * belonging to one user. For default meals, this value will be 1 for
         * BREAKFAST, 2 for LUNCH, 3 for DINNER, and 4 for SNACKS. If a user
         * was given the ability to rename their meals and decided to flip the
         * names of their BREAKFAST and LUNCH meals, the mealIndex value would
         * remain the same.
         *
         * Example: 2.
         *
         * @var int|null
         */
        public ?int $mealIndex = null,
        /**
         * Human-readable name for this meal.
         *
         * Example: 'Lunch'.
         *
         * @var string|null
         */
        public ?string $mealName = null,
        /**
         * @var LocalTime|null
         */
        public ?LocalTime $startTime = null,
        /**
         * A flag that indicates whether the meal name has been translated.
         *
         * @var bool|null
         */
        public ?bool $translated = null,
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
            defaultMealName: Hydrator::string($data, 'defaultMealName'),
            displayOrder: Hydrator::int($data, 'displayOrder'),
            endTime: Hydrator::object($data, 'endTime', LocalTime::fromArray(...)),
            goals: Hydrator::object($data, 'goals', NutritionGoals::fromArray(...)),
            mealId: Hydrator::int($data, 'mealId'),
            mealIndex: Hydrator::int($data, 'mealIndex'),
            mealName: Hydrator::string($data, 'mealName'),
            startTime: Hydrator::object($data, 'startTime', LocalTime::fromArray(...)),
            translated: Hydrator::bool($data, 'translated'),
        );
    }
}
