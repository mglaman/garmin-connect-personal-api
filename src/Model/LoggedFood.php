<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Logged food details.
 *
 * Generated from the LoggedFoodDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class LoggedFood
{
    public function __construct(
        /**
         * Custom Meal Id associated (if any) with the food.
         *
         * Example: 12345.
         *
         * @var int|null
         */
        public ?int $customMealId = null,
        /**
         * Partner-provided food images in various sizes.
         *
         * @var list<FoodImage>|null
         */
        public ?array $foodImages = null,
        /**
         * @var bool|null
         */
        public ?bool $foodInactive = null,
        /**
         * @var FoodMetadata|null
         */
        public ?FoodMetadata $foodMetaData = null,
        /**
         * Unique identifier for the custom meal item
         *
         * Example: '12e1d7c0-f79f-458a-91ba-dec2dd35ede1'.
         *
         * @var string|null
         */
        public ?string $id = null,
        /**
         * Whether the food is favorited by the user.
         *
         * @var bool|null
         */
        public ?bool $isFavorite = null,
        /**
         * Category of the log event, representing the type of food log action.
         * Possible values: REGULAR_LOG, QUICK_ADD, IMAGE_RECOGNITION, BARCODE
         * etc.
         *
         * One of: REGULAR_LOG, QUICK_ADD, IMAGE_RECOGNITION, BARCODE, UNKNOWN.
         * Example: 'REGULAR_LOG'.
         *
         * @var string|null
         */
        public ?string $logCategory = null,
        /**
         * Unique identifier (UUID) for the food log this event belongs to.
         *
         * Example: 'a1b2c3d4-e5f6-7890-abcd-ef1234567890'.
         *
         * @var string|null
         */
        public ?string $logId = null,
        /**
         * Source for this food event.
         *
         * Example: 'GCM or GCW or DEVICE'.
         *
         * @var string|null
         */
        public ?string $logSource = null,
        /**
         * Timestamp for the initiation/firing of this event; always given as
         * an ISO-8601 timestamp and in the UTC timezone. This timestamp does
         * not need to match the mealDate for this event, as users can update
         * food logs for past and future dates.
         *
         * Format: date-time. Example: '2023-08-01T08:00:00Z'.
         *
         * @var string|null
         */
        public ?string $logTimestamp = null,
        /**
         * Time (with date and timezone offset) user picked when user logged
         * the food.
         *
         * Format: date-time. Example: '2023-08-01T08:00:00-07:00'.
         *
         * @var string|null
         */
        public ?string $mealDateTimeWithOffset = null,
        /**
         * ID of the meal for which this food was logged.
         *
         * @var int|null
         */
        public ?int $mealId = null,
        /**
         * Time (just to the hour as of now) user picked when user logged the
         * food.
         *
         * Format: time. Example: '08:00:00'.
         *
         * @var string|null
         */
        public ?string $mealTime = null,
        /**
         * @var NutritionContent|null
         */
        public ?NutritionContent $nutritionContent = null,
        /**
         * The number of servings being added/removed.
         *
         * This is NOT the serving size; the given food in each event
         * represents a single serving, regardless of how that serving is
         * defined/measured for that specific food. This field is simply a
         * multiplier to the nutrition content of that serving.
         *
         * Example: 1.6.
         *
         * @var float|null
         */
        public ?float $servingQty = null,
        /**
         * Type of consumable; FOOD or RECIPE
         *
         * One of: FOOD, RECIPE, MEAL. Example: 'FOOD'.
         *
         * @var string|null
         */
        public ?string $type = null,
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
            customMealId: Hydrator::int($data, 'customMealId'),
            foodImages: Hydrator::list($data, 'foodImages', FoodImage::fromArray(...)),
            foodInactive: Hydrator::bool($data, 'foodInactive'),
            foodMetaData: Hydrator::object($data, 'foodMetaData', FoodMetadata::fromArray(...)),
            id: Hydrator::string($data, 'id'),
            isFavorite: Hydrator::bool($data, 'isFavorite'),
            logCategory: Hydrator::string($data, 'logCategory'),
            logId: Hydrator::string($data, 'logId'),
            logSource: Hydrator::string($data, 'logSource'),
            logTimestamp: Hydrator::string($data, 'logTimestamp'),
            mealDateTimeWithOffset: Hydrator::string($data, 'mealDateTimeWithOffset'),
            mealId: Hydrator::int($data, 'mealId'),
            mealTime: Hydrator::string($data, 'mealTime'),
            nutritionContent: Hydrator::object($data, 'nutritionContent', NutritionContent::fromArray(...)),
            servingQty: Hydrator::float($data, 'servingQty'),
            type: Hydrator::string($data, 'type'),
        );
    }
}
