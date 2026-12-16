<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Information about a sensor or accessory associated with the activity
 * ignoring built-in sensors and the device that recorded the activity.
 *
 * Generated from the SensorInfoDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SensorInfo
{
    public function __construct(
        /**
         * Sensor or accessory manufacturer
         *
         * Example: 'GARMIN'.
         *
         * @var string|null
         */
        public ?string $manufacturer = null,
        /**
         * Serial number identifying the sensor or accessory.
         *
         * Example: 30218472.
         *
         * @var int|null
         */
        public ?int $serialNumber = null,
        /**
         * Product SKU or part number for the accessory, when available, such
         * as a Garmin part number or a Tacx product code.
         *
         * Example: '006-B2900-00'.
         *
         * @var string|null
         */
        public ?string $sku = null,
        /**
         * Numeric product identifier from the device information.
         *
         * Example: 2900.
         *
         * @var int|null
         */
        public ?int $fitProductNumber = null,
        /**
         * Communication source, such as ANT, ANTPLUS or BLUETOOTH_LOW_ENERGY
         *
         * Example: 'ANTPLUS'.
         *
         * @var string|null
         */
        public ?string $sourceType = null,
        /**
         * ANT+ device type name, such as HEART_RATE or BIKE_POWER. Applicable
         * to sensors whose sourceType is ANTPLUS.
         *
         * Example: 'HEART_RATE'.
         *
         * @var string|null
         */
        public ?string $antplusDeviceType = null,
        /**
         * Built-in device type name, such as WHR for a wrist heart rate
         * sensor. Applicable when sourceType is LOCAL
         *
         * Example: 'WHR'.
         *
         * @var string|null
         */
        public ?string $localDeviceType = null,
        /**
         * Location of the sensor on the user's body, expressed as a body
         * location name, when known.
         *
         * Example: 'WAIST_MID_BACK'.
         *
         * @var string|null
         */
        public ?string $bodyLocation = null,
        /**
         * Version of the sensor's internal software, when known.
         *
         * Example: 1.18.
         *
         * @var float|null
         */
        public ?float $softwareVersion = null,
        /**
         * Qualitative battery condition, such as GOOD, OK, or LOW. Distinct
         * from the numeric batteryLevel percentage.
         *
         * Example: 'GOOD'.
         *
         * @var string|null
         */
        public ?string $batteryStatus = null,
        /**
         * Bluetooth Low Energy device type name, such as HEART_RATE or
         * BIKE_TRAINER. Applicable to sensors whose sourceType is
         * BLUETOOTH_LOW_ENERGY.
         *
         * Example: 'BIKE_TRAINER'.
         *
         * @var string|null
         */
        public ?string $bleDeviceType = null,
        /**
         * Name of the sensor or accessory product, when available.
         *
         * Example: 'HRM-Pro'.
         *
         * @var string|null
         */
        public ?string $productName = null,
        /**
         * Remaining sensor battery charge as a percentage, when available.
         *
         * Example: 85.
         *
         * @var int|null
         */
        public ?int $batteryLevel = null,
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
            manufacturer: Hydrator::string($data, 'manufacturer'),
            serialNumber: Hydrator::int($data, 'serialNumber'),
            sku: Hydrator::string($data, 'sku'),
            fitProductNumber: Hydrator::int($data, 'fitProductNumber'),
            sourceType: Hydrator::string($data, 'sourceType'),
            antplusDeviceType: Hydrator::string($data, 'antplusDeviceType'),
            localDeviceType: Hydrator::string($data, 'localDeviceType'),
            bodyLocation: Hydrator::string($data, 'bodyLocation'),
            softwareVersion: Hydrator::float($data, 'softwareVersion'),
            batteryStatus: Hydrator::string($data, 'batteryStatus'),
            bleDeviceType: Hydrator::string($data, 'bleDeviceType'),
            productName: Hydrator::string($data, 'productName'),
            batteryLevel: Hydrator::int($data, 'batteryLevel'),
        );
    }
}
