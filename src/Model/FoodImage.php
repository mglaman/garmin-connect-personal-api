<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Represents an image of a food item in a specific size.
 *
 * Generated from the FoodImageDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class FoodImage
{
    public function __construct(
        /**
         * Type of the image (e.g., 0 for default)
         *
         * Example: '0'.
         *
         * @var string|null
         */
        public ?string $imageType = null,
        /**
         * URL of the food image
         *
         * Example:
         * 'https://www.foodimagedb.com/food-images/uuid_1024x1024.png'.
         *
         * @var string|null
         */
        public ?string $imageUrl = null,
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
            imageType: Hydrator::string($data, 'imageType'),
            imageUrl: Hydrator::string($data, 'imageUrl'),
        );
    }
}
