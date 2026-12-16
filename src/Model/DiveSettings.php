<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Dive computer settings associated with the activity. Model, water
 * type, and setpoint switch modes use numeric codes. Closed-circuit
 * rebreather (CCR) fields describe oxygen partial pressure (PO2)
 * setpoints and their switching behavior.
 *
 * Generated from the DiveSettingsDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DiveSettings
{
    public function __construct(
        /**
         * Name of the dive settings profile.
         *
         * Example: 'Default'.
         *
         * @var string|null
         */
        public ?string $name = null,
        /**
         * Tissue model code used for decompression calculations; 0 identifies
         * ZHL_16C.
         *
         * Example: 0.
         *
         * @var int|null
         */
        public ?int $model = null,
        /**
         * Low gradient factor used to control decompression conservatism,
         * expressed as a percentage.
         *
         * Example: 30.
         *
         * @var int|null
         */
        public ?int $gfLow = null,
        /**
         * High gradient factor used to control decompression conservatism,
         * expressed as a percentage.
         *
         * Example: 70.
         *
         * @var int|null
         */
        public ?int $gfHigh = null,
        /**
         * Water type code: 0 for fresh water, 1 for salt water, 2 for the
         * EN13319 reference or 3 for custom density
         *
         * Example: 1.
         *
         * @var int|null
         */
        public ?int $waterType = null,
        /**
         * Water density, in kilograms per cubic meter (kg/m^3). Typical values
         * are 1000 for fresh water and 1025 for salt water; a custom water
         * type permits a custom density.
         *
         * Example: 1025.
         *
         * @var float|null
         */
        public ?float $waterDensity = null,
        /**
         * Switching mode for the CCR low oxygen partial pressure setpoint: 0
         * for manual or 1 for automatic.
         *
         * Example: 1.
         *
         * @var int|null
         */
        public ?int $ccrLowSetpointSwitchMode = null,
        /**
         * Target oxygen partial pressure (PO2) for the CCR low setpoint, as
         * recorded by the dive computer.
         *
         * Example: 0.7.
         *
         * @var float|null
         */
        public ?float $ccrLowSetpoint = null,
        /**
         * Depth, in meters, at which the dive computer switches to the CCR low
         * setpoint when automatic switching is enabled.
         *
         * Example: 6.
         *
         * @var float|null
         */
        public ?float $ccrLowSetpointDepth = null,
        /**
         * Switching mode for the CCR high oxygen partial pressure setpoint: 0
         * for manual or 1 for automatic
         *
         * @var int|null
         */
        public ?int $ccrHighSetpointSwitchMode = null,
        /**
         * Target oxygen partial pressure (PO2) for the CCR high setpoint, as
         * recorded by the dive computer.
         *
         * Example: 1.3.
         *
         * @var float|null
         */
        public ?float $ccrHighSetpoint = null,
        /**
         * Depth, in meters, at which the dive computer switches to the CCR
         * high setpoint when automatic switching is enabled.
         *
         * Example: 20.
         *
         * @var float|null
         */
        public ?float $ccrHighSetpointDepth = null,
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
            name: Hydrator::string($data, 'name'),
            model: Hydrator::int($data, 'model'),
            gfLow: Hydrator::int($data, 'gfLow'),
            gfHigh: Hydrator::int($data, 'gfHigh'),
            waterType: Hydrator::int($data, 'waterType'),
            waterDensity: Hydrator::float($data, 'waterDensity'),
            ccrLowSetpointSwitchMode: Hydrator::int($data, 'ccrLowSetpointSwitchMode'),
            ccrLowSetpoint: Hydrator::float($data, 'ccrLowSetpoint'),
            ccrLowSetpointDepth: Hydrator::float($data, 'ccrLowSetpointDepth'),
            ccrHighSetpointSwitchMode: Hydrator::int($data, 'ccrHighSetpointSwitchMode'),
            ccrHighSetpoint: Hydrator::float($data, 'ccrHighSetpoint'),
            ccrHighSetpointDepth: Hydrator::float($data, 'ccrHighSetpointDepth'),
        );
    }
}
