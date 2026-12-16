<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Universally unique identifier
 *
 * Generated from the UUID schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class Uuid
{
    public function __construct(
        /**
         * @var string|null
         */
        public ?string $uuid = null,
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
            uuid: Hydrator::string($data, 'uuid'),
        );
    }
}
