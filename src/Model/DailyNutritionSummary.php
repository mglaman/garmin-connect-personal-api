<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Summary of goals, nutrients consumed, and discrete events by a user
 * on a given day.
 *
 * Generated from the DailyNutritionSummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailyNutritionSummary
{
    public function __construct(
        /**
         * @var ThinNutritionContent|null
         */
        public ?ThinNutritionContent $dailyNutritionContent = null,
        /**
         * @var NutritionGoals|null
         */
        public ?NutritionGoals $dailyNutritionGoals = null,
        /**
         * @var LocalTime|null
         */
        public ?LocalTime $dayEndTime = null,
        /**
         * @var LocalTime|null
         */
        public ?LocalTime $dayStartTime = null,
        /**
         * Unique logged foods details with all available serving sizes.
         * Favorite flag won't be correctly populated in this context.
         *
         * @var list<Food>|null
         */
        public ?array $loggedFoodsWithServingSizes = null,
        /**
         * simple date in the YYYY-MM-DD format
         *
         * Example: '2025-04-14'.
         *
         * @var string|null
         */
        public ?string $mealDate = null,
        /**
         * Meal-by-meal breakdown of calories and other nutrients consumed by
         * the user on the given date. This list contains only enabled meals on
         * the given date.
         *
         * @var list<MealDetails>|null
         */
        public ?array $mealDetails = null,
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
            dailyNutritionContent: Hydrator::object($data, 'dailyNutritionContent', ThinNutritionContent::fromArray(...)),
            dailyNutritionGoals: Hydrator::object($data, 'dailyNutritionGoals', NutritionGoals::fromArray(...)),
            dayEndTime: Hydrator::object($data, 'dayEndTime', LocalTime::fromArray(...)),
            dayStartTime: Hydrator::object($data, 'dayStartTime', LocalTime::fromArray(...)),
            loggedFoodsWithServingSizes: Hydrator::list($data, 'loggedFoodsWithServingSizes', Food::fromArray(...)),
            mealDate: Hydrator::string($data, 'mealDate'),
            mealDetails: Hydrator::list($data, 'mealDetails', MealDetails::fromArray(...)),
        );
    }
}
