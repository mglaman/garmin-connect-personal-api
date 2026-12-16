<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * A serving of food as defined by a nutrition partner/user-created
 * food(custom food).
 *
 * Generated from the FoodDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class Food
{
    public function __construct(
        /**
         * Partner-provided food images in various sizes.
         *
         * @var list<FoodImage>|null
         */
        public ?array $foodImages = null,
        /**
         * @var FoodMetadata|null
         */
        public ?FoodMetadata $foodMetaData = null,
        /**
         * Indicates if the food is marked as favorite by the user.
         *
         * @var bool|null
         */
        public ?bool $isFavorite = null,
        /**
         * Nutrition content (calories, carbs, fats, proteins, etc.) for this
         * food.
         *
         * @var list<NutritionContent>|null
         */
        public ?array $nutritionContents = null,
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
            foodImages: Hydrator::list($data, 'foodImages', FoodImage::fromArray(...)),
            foodMetaData: Hydrator::object($data, 'foodMetaData', FoodMetadata::fromArray(...)),
            isFavorite: Hydrator::bool($data, 'isFavorite'),
            nutritionContents: Hydrator::list($data, 'nutritionContents', NutritionContent::fromArray(...)),
        );
    }
}
