<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The EventTypeDTO schema.
 *
 * Generated from the EventTypeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class EventType
{
    public function __construct(
        /**
         * Identifier of the event classification associated with the activity
         *
         * @var int|null
         */
        public ?int $typeId = null,
        /**
         * Key identifying the event classification associated with the
         * activity, such as race, training, recreation, fitness, specialEvent,
         * or uncategorized
         *
         * Example: 'race'.
         *
         * @var string|null
         */
        public ?string $typeKey = null,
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
        );
    }
}
