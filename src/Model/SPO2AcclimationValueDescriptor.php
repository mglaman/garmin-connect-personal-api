<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SPO2AcclimationValueDescriptorDTO schema.
 *
 * Generated from the SPO2AcclimationValueDescriptorDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SPO2AcclimationValueDescriptor
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $spo2ValueDescIndex = null,
        /**
         * Name of the column described: timestamp, spo2Level, or
         * monitoringEnvironmentLevel.
         *
         * @var string|null
         */
        public ?string $spo2ValueDescKey = null,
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
            spo2ValueDescIndex: Hydrator::int($data, 'spo2ValueDescIndex'),
            spo2ValueDescKey: Hydrator::string($data, 'spo2ValueDescKey'),
        );
    }
}
