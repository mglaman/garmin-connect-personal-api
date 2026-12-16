<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The MonitoringEnvironmentValueDescriptorDTO schema.
 *
 * Generated from the MonitoringEnvironmentValueDescriptorDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MonitoringEnvironmentValueDescriptor
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $monEnvValueDescIndex = null,
        /**
         * Name of the column described: timestamp or
         * monitoringEnvironmentLevel.
         *
         * @var string|null
         */
        public ?string $monEnvValueDescKey = null,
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
            monEnvValueDescIndex: Hydrator::int($data, 'monEnvValueDescIndex'),
            monEnvValueDescKey: Hydrator::string($data, 'monEnvValueDescKey'),
        );
    }
}
