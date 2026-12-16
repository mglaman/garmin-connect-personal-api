<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Metadata for food items.
 *
 * Generated from the FoodMetadataDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class FoodMetadata
{
    public function __construct(
        /**
         * Brand name for this food.
         *
         * Example: 'Nestle'.
         *
         * @var string|null
         */
        public ?string $brandName = null,
        /**
         * The custom food type identifier. FOOD or RECIPE
         *
         * One of: FOOD, RECIPE, MEAL. Example: 'FOOD'.
         *
         * @var string|null
         */
        public ?string $customFoodType = null,
        /**
         * Unique identifier for this food as defined by the system.
         *
         * Example: '5642356'.
         *
         * @var string|null
         */
        public ?string $foodId = null,
        /**
         * URL to get image of the food from the client.
         *
         * Example: ' https://www.foodimage.com/test.png'.
         *
         * @var string|null
         */
        public ?string $foodImageUrl = null,
        /**
         * Nutrition content (calories, carbs, fats, proteins, etc.) for this
         * food for various serving size.
         *
         * Example: 'Toast with Eggs'.
         *
         * @var string|null
         */
        public ?string $foodName = null,
        /**
         * Type of the food Generic or Brand. Only populated for food from
         * FatSecret data source.
         *
         * One of: GENERIC, BRAND.
         *
         * @var string|null
         */
        public ?string $foodType = null,
        /**
         * Image UUID for the food.
         *
         * Example: '123e4567-e89b-12d3-a456-426614174000'.
         *
         * @var string|null
         */
        public ?string $imageUuid = null,
        /**
         * Language Code for this food.
         *
         * Example: 'EN'.
         *
         * @var string|null
         */
        public ?string $languageCode = null,
        /**
         * Region Code for this food.
         *
         * Example: 'US'.
         *
         * @var string|null
         */
        public ?string $regionCode = null,
        /**
         * Source for this food.
         *
         * One of: GARMIN, FATSECRET. Example: 'Garmin or FatSecret'.
         *
         * @var string|null
         */
        public ?string $source = null,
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
            brandName: Hydrator::string($data, 'brandName'),
            customFoodType: Hydrator::string($data, 'customFoodType'),
            foodId: Hydrator::string($data, 'foodId'),
            foodImageUrl: Hydrator::string($data, 'foodImageUrl'),
            foodName: Hydrator::string($data, 'foodName'),
            foodType: Hydrator::string($data, 'foodType'),
            imageUuid: Hydrator::string($data, 'imageUuid'),
            languageCode: Hydrator::string($data, 'languageCode'),
            regionCode: Hydrator::string($data, 'regionCode'),
            source: Hydrator::string($data, 'source'),
        );
    }
}
