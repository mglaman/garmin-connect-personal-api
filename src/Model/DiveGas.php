<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Gas mixture and associated tank information for a dive. Includes gas
 * composition and configuration recorded by the dive computer, plus
 * manually entered volume, tank, pressure, and consumption details
 * when available.
 *
 * Generated from the DiveGasDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DiveGas
{
    public function __construct(
        /**
         * Helium content of the gas mixture, expressed as a percentage.
         *
         * Example: 0.
         *
         * @var int|null
         */
        public ?int $heliumContent = null,
        /**
         * Oxygen content of the gas mixture, expressed as a percentage.
         *
         * Example: 21.
         *
         * @var int|null
         */
        public ?int $oxygenContent = null,
        /**
         * Dive gas status code: 0 for disabled, 1 for enabled or 2 for backup
         * only.
         *
         * Example: 1.
         *
         * @var int|null
         */
        public ?int $status = null,
        /**
         * Zero-based index identifying the gas in the dive gas list. Index 0
         * represents the bottom gas.
         *
         * Example: 0.
         *
         * @var int|null
         */
        public ?int $gasIndex = null,
        /**
         * Manually entered gas volume, expressed in the unit identified by
         * volumeUnit.unitKey. This field is not supplied by the device's dive
         * gas message.
         *
         * Example: 12.
         *
         * @var float|null
         */
        public ?float $volume = null,
        /**
         * Unit for volume, such as liter or cubicfoot.
         *
         * @var Unit|null
         */
        public ?Unit $volumeUnit = null,
        /**
         * User-entered tank material or type, such as steel, aluminum, or
         * other.
         *
         * Example: 'Steel'.
         *
         * @var string|null
         */
        public ?string $tankType = null,
        /**
         * Tank pressure at the start of the dive, expressed in the unit
         * identified by tankStartingPressureUnit.
         *
         * Example: 200.
         *
         * @var float|null
         */
        public ?float $tankStartingPressure = null,
        /**
         * Unit for tankStartingPressure, such as bar or psi.
         *
         * @var Unit|null
         */
        public ?Unit $tankStartingPressureUnit = null,
        /**
         * Tank pressure at the end of the dive, expressed in the unit
         * identified by tankEndingPressureUnit.unitKey.
         *
         * Example: 50.
         *
         * @var float|null
         */
        public ?float $tankEndingPressure = null,
        /**
         * Unit for tankEndingPressure, such as bar or psi.
         *
         * @var Unit|null
         */
        public ?Unit $tankEndingPressureUnit = null,
        /**
         * Tank size, expressed in the unit identified by tankSizeUnit.unitKey.
         *
         * Example: 12.
         *
         * @var float|null
         */
        public ?float $tankSize = null,
        /**
         * Unit for tankSize, such as liter or cubicfoot.
         *
         * @var Unit|null
         */
        public ?Unit $tankSizeUnit = null,
        /**
         * Surface air consumption (SAC) rate associated with the gas.
         *
         * Example: 15.
         *
         * @var float|null
         */
        public ?float $sacRate = null,
        /**
         * Dive gas mode code: 0 for open circuit or 1 for closed-circuit
         * diluent.
         *
         * Example: 0.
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
            status: Hydrator::int($data, 'status'),
            gasIndex: Hydrator::int($data, 'gasIndex'),
            volume: Hydrator::float($data, 'volume'),
            volumeUnit: Hydrator::object($data, 'volumeUnit', Unit::fromArray(...)),
            tankType: Hydrator::string($data, 'tankType'),
            tankStartingPressure: Hydrator::float($data, 'tankStartingPressure'),
            tankStartingPressureUnit: Hydrator::object($data, 'tankStartingPressureUnit', Unit::fromArray(...)),
            tankEndingPressure: Hydrator::float($data, 'tankEndingPressure'),
            tankEndingPressureUnit: Hydrator::object($data, 'tankEndingPressureUnit', Unit::fromArray(...)),
            tankSize: Hydrator::float($data, 'tankSize'),
            tankSizeUnit: Hydrator::object($data, 'tankSizeUnit', Unit::fromArray(...)),
            sacRate: Hydrator::float($data, 'sacRate'),
            gasMode: Hydrator::int($data, 'gasMode'),
        );
    }
}
