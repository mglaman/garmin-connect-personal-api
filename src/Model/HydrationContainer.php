<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The HydrationContainer schema.
 *
 * Generated from the HydrationContainer schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HydrationContainer
{
    public function __construct(
        /**
         * @var string|null
         */
        public ?string $name = null,
        /**
         * @var int|null
         */
        public ?int $volume = null,
        /**
         * @var string|null
         */
        public ?string $unit = null,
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
            name: Hydrator::string($data, 'name'),
            volume: Hydrator::int($data, 'volume'),
            unit: Hydrator::string($data, 'unit'),
        );
    }
}
