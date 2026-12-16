<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The device display units. Currently only populated on Fly activities
 *
 * Generated from the DeviceDisplayUnitsDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DeviceDisplayUnits
{
    public function __construct(
        /**
         * Distance display measure from the device
         *
         * @var string|null
         */
        public ?string $distanceDisplayMeasure = null,
        /**
         * Elevation display measure from the device
         *
         * @var string|null
         */
        public ?string $elevationDisplayMeasure = null,
        /**
         * Speed display measure from the device
         *
         * @var string|null
         */
        public ?string $speedDisplayMeasure = null,
        /**
         * Vertical speed display measure from the device
         *
         * @var string|null
         */
        public ?string $verticalSpeedDisplayMeasure = null,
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
            distanceDisplayMeasure: Hydrator::string($data, 'distanceDisplayMeasure'),
            elevationDisplayMeasure: Hydrator::string($data, 'elevationDisplayMeasure'),
            speedDisplayMeasure: Hydrator::string($data, 'speedDisplayMeasure'),
            verticalSpeedDisplayMeasure: Hydrator::string($data, 'verticalSpeedDisplayMeasure'),
        );
    }
}
