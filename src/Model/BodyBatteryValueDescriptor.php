<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The BodyBatteryValueDescriptorDTO schema.
 *
 * Generated from the BodyBatteryValueDescriptorDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BodyBatteryValueDescriptor
{
    public function __construct(
        /**
         * Column index into each row of bodyBatteryValuesArray that this
         * descriptor describes.
         *
         * @var int|null
         */
        public ?int $bodyBatteryValueDescriptorIndex = null,
        /**
         * Name of the column described by this descriptor: timestamp,
         * bodyBatteryLevel, bodyBatteryStatus, or bodyBatteryVersion.
         *
         * @var string|null
         */
        public ?string $bodyBatteryValueDescriptorKey = null,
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
            bodyBatteryValueDescriptorIndex: Hydrator::int($data, 'bodyBatteryValueDescriptorIndex'),
            bodyBatteryValueDescriptorKey: Hydrator::string($data, 'bodyBatteryValueDescriptorKey'),
        );
    }
}
