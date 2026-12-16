<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SPO2ValueDescriptorDTO schema.
 *
 * Generated from the SPO2ValueDescriptorDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SPO2ValueDescriptor
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $spo2ValueDescriptorIndex = null,
        /**
         * @var string|null
         */
        public ?string $spo2ValueDescriptorKey = null,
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
            spo2ValueDescriptorIndex: Hydrator::int($data, 'spo2ValueDescriptorIndex'),
            spo2ValueDescriptorKey: Hydrator::string($data, 'spo2ValueDescriptorKey'),
        );
    }
}
