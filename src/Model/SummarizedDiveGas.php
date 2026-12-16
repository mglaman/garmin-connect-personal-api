<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SummarizedDiveGasDTO schema.
 *
 * Generated from the SummarizedDiveGasDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SummarizedDiveGas
{
    public function __construct(
        /**
         * Helium content of the gas mixture, as a percentage
         *
         * @var int|null
         */
        public ?int $heliumContent = null,
        /**
         * Oxygen content of the gas mixture, as a percentage
         *
         * @var int|null
         */
        public ?int $oxygenContent = null,
        /**
         * Index of the gas mixture in the dive configuration
         *
         * @var int|null
         */
        public ?int $gasIndex = null,
        /**
         * Gas mode code for the dive configuration
         *
         * @var int|null
         */
        public ?int $gasMode = null,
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
            heliumContent: Hydrator::int($data, 'heliumContent'),
            oxygenContent: Hydrator::int($data, 'oxygenContent'),
            gasIndex: Hydrator::int($data, 'gasIndex'),
            gasMode: Hydrator::int($data, 'gasMode'),
        );
    }
}
