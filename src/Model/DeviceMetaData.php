<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Metadata about a device, including the device ID, type ID, version
 * ID, version string, and name.
 *
 * Generated from the DeviceMetaDataDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DeviceMetaData
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $deviceId = null,
        /**
         * Identifier of the device type/model.
         *
         * @var int|null
         */
        public ?int $deviceTypeId = null,
        /**
         * Identifier of the specific device firmware/version record.
         *
         * @var int|null
         */
        public ?int $deviceVersionId = null,
        /**
         * Human-readable version string of the device firmware.
         *
         * @var string|null
         */
        public ?string $deviceVersion = null,
        /**
         * Display name of the device.
         *
         * @var string|null
         */
        public ?string $deviceName = null,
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
            deviceId: Hydrator::int($data, 'deviceId'),
            deviceTypeId: Hydrator::int($data, 'deviceTypeId'),
            deviceVersionId: Hydrator::int($data, 'deviceVersionId'),
            deviceVersion: Hydrator::string($data, 'deviceVersion'),
            deviceName: Hydrator::string($data, 'deviceName'),
        );
    }
}
