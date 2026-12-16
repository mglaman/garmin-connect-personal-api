<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Summary of nutrients consumed by a user during a given meal on some
 * date.
 *
 * Generated from the MealDetailsDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MealDetails
{
    public function __construct(
        /**
         * Foods for this meal time have been logged
         *
         * @var list<LoggedFood>|null
         */
        public ?array $loggedFoods = null,
        /**
         * @var Meal|null
         */
        public ?Meal $meal = null,
        /**
         * @var ThinNutritionContent|null
         */
        public ?ThinNutritionContent $mealNutritionContent = null,
        /**
         * @var NutritionGoals|null
         */
        public ?NutritionGoals $mealNutritionGoals = null,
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
            loggedFoods: Hydrator::list($data, 'loggedFoods', LoggedFood::fromArray(...)),
            meal: Hydrator::object($data, 'meal', Meal::fromArray(...)),
            mealNutritionContent: Hydrator::object($data, 'mealNutritionContent', ThinNutritionContent::fromArray(...)),
            mealNutritionGoals: Hydrator::object($data, 'mealNutritionGoals', NutritionGoals::fromArray(...)),
        );
    }
}
