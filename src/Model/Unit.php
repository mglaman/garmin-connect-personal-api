<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UnitDTO schema.
 *
 * Generated from the UnitDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class Unit
{
    public function __construct(
        /**
         * Case-sensitive identifier for the unit of the associated
         * measurement, such as kilogram or pound for weight, or meter or foot
         * for distance.
         *
         * Example: 'kilogram'.
         *
         * @var string|null
         */
        public ?string $unitKey = null,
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
            unitKey: Hydrator::string($data, 'unitKey'),
        );
    }
}
