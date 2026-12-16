<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Activity type identifier, key, and reference to its parent activity
 * type
 *
 * Generated from the ActivityTypeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ActivityType
{
    public function __construct(
        /**
         * Identifier of the activity type
         *
         * @var int|null
         */
        public ?int $typeId = null,
        /**
         * Key identifying the activity type
         *
         * @var string|null
         */
        public ?string $typeKey = null,
        /**
         * Reference to the typeId of the parent activity type. A value of 17
         * means the current activity type is a parent activity type.
         *
         * @var int|null
         */
        public ?int $parentTypeId = null,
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
            typeId: Hydrator::int($data, 'typeId'),
            typeKey: Hydrator::string($data, 'typeKey'),
            parentTypeId: Hydrator::int($data, 'parentTypeId'),
        );
    }
}
