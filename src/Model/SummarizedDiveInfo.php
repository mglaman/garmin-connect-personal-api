<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SummarizedDiveInfoDTO schema.
 *
 * Generated from the SummarizedDiveInfoDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SummarizedDiveInfo
{
    public function __construct(
        /**
         * Diver weight; its unit is provided by weightUnit.
         *
         * @var float|null
         */
        public ?float $weight = null,
        /**
         * Additional Unit details for the dive
         *
         * @var Unit|null
         */
        public ?Unit $weightUnit = null,
        /**
         * Dive visibility; its unit is provided by visibilityUnit.
         *
         * @var float|null
         */
        public ?float $visibility = null,
        /**
         * Additional Unit details for the dive
         *
         * @var Unit|null
         */
        public ?Unit $visibilityUnit = null,
        /**
         * The surface condition associated with the dive
         *
         * @var string|null
         */
        public ?string $surfaceCondition = null,
        /**
         * The current associated with the dive
         *
         * @var string|null
         */
        public ?string $current = null,
        /**
         * Water type code used for the dive settings
         *
         * @var int|null
         */
        public ?int $waterType = null,
        /**
         * Water density in kilograms per cubic meter
         *
         * @var float|null
         */
        public ?float $waterDensity = null,
        /**
         * Gas mixtures recorded for the dive
         *
         * @var list<SummarizedDiveGas>|null
         */
        public ?array $summarizedDiveGases = null,
        /**
         * Total time spent at the surface, in seconds
         *
         * @var int|null
         */
        public ?int $totalSurfaceTime = null,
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
            weight: Hydrator::float($data, 'weight'),
            weightUnit: Hydrator::object($data, 'weightUnit', Unit::fromArray(...)),
            visibility: Hydrator::float($data, 'visibility'),
            visibilityUnit: Hydrator::object($data, 'visibilityUnit', Unit::fromArray(...)),
            surfaceCondition: Hydrator::string($data, 'surfaceCondition'),
            current: Hydrator::string($data, 'current'),
            waterType: Hydrator::int($data, 'waterType'),
            waterDensity: Hydrator::float($data, 'waterDensity'),
            summarizedDiveGases: Hydrator::list($data, 'summarizedDiveGases', SummarizedDiveGas::fromArray(...)),
            totalSurfaceTime: Hydrator::int($data, 'totalSurfaceTime'),
        );
    }
}
