<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SimpleActivityTypeDTO schema.
 *
 * Generated from the SimpleActivityTypeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SimpleActivityType
{
    public function __construct(
        /**
         * String identifier for the activity type
         *
         * @var string|null
         */
        public ?string $key = null,
        /**
         * Activity type key for the activity type's parent activity type, if
         * any. Parent activity types will have a null parent.
         *
         * @var string|null
         */
        public ?string $parent = null,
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
            key: Hydrator::string($data, 'key'),
            parent: Hydrator::string($data, 'parent'),
        );
    }
}
