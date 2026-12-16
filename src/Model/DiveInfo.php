<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Dive-specific information combining data recorded by the dive
 * computer with user-entered details about equipment, conditions, and
 * dive buddies.
 *
 * Generated from the DiveInfoDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DiveInfo
{
    public function __construct(
        /**
         * Weight used for the dive, expressed in the unit identified by
         * weightUnit.unitKey.
         *
         * Example: 6.
         *
         * @var float|null
         */
        public ?float $weight = null,
        /**
         * Unit for weight, such as kilogram or pound.
         *
         * @var Unit|null
         */
        public ?Unit $weightUnit = null,
        /**
         * User-entered type or description of the exposure suit worn during
         * the dive.
         *
         * Example: 'Wetsuit'.
         *
         * @var string|null
         */
        public ?string $exposureSuit = null,
        /**
         * Exposure suit thickness, in millimeters.
         *
         * Example: 5.
         *
         * @var float|null
         */
        public ?float $suitThickness = null,
        /**
         * Underwater visibility distance, expressed in the unit identified by
         * visibilityUnit.unitKey.
         *
         * Example: 15.
         *
         * @var float|null
         */
        public ?float $visibility = null,
        /**
         * Unit for visibility, such as meter or foot.
         *
         * @var Unit|null
         */
        public ?Unit $visibilityUnit = null,
        /**
         * User-entered description of water conditions at the surface.
         *
         * Example: 'Calm'.
         *
         * @var string|null
         */
        public ?string $surfaceCondition = null,
        /**
         * User-entered description of the water current during the dive.
         *
         * Example: 'Mild'.
         *
         * @var string|null
         */
        public ?string $current = null,
        /**
         * User-entered method or location of entry into the water.
         *
         * Example: 'Shore'.
         *
         * @var string|null
         */
        public ?string $entryType = null,
        /**
         * User-entered equipment details for the dive, returned as a single
         * string rather than an array.
         *
         * Example: 'Mask, fins, and buoyancy compensator'.
         *
         * @var string|null
         */
        public ?string $equipments = null,
        /**
         * User-entered name or description of the dive buddy or buddies.
         *
         * @var string|null
         */
        public ?string $buddy = null,
        /**
         * Dive computer settings associated with the activity, including
         * decompression model, water properties, and closed-circuit rebreather
         * setpoints when available.
         *
         * @var DiveSettings|null
         */
        public ?DiveSettings $diveSettings = null,
        /**
         * Gas mixture and tank information associated with the dive.
         *
         * @var list<DiveGas>|null
         */
        public ?array $diveGases = null,
        /**
         * Total surface interval time, in seconds, accumulated from the dive
         * summaries associated with the activity.
         *
         * Example: 300.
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
            exposureSuit: Hydrator::string($data, 'exposureSuit'),
            suitThickness: Hydrator::float($data, 'suitThickness'),
            visibility: Hydrator::float($data, 'visibility'),
            visibilityUnit: Hydrator::object($data, 'visibilityUnit', Unit::fromArray(...)),
            surfaceCondition: Hydrator::string($data, 'surfaceCondition'),
            current: Hydrator::string($data, 'current'),
            entryType: Hydrator::string($data, 'entryType'),
            equipments: Hydrator::string($data, 'equipments'),
            buddy: Hydrator::string($data, 'buddy'),
            diveSettings: Hydrator::object($data, 'diveSettings', DiveSettings::fromArray(...)),
            diveGases: Hydrator::list($data, 'diveGases', DiveGas::fromArray(...)),
            totalSurfaceTime: Hydrator::int($data, 'totalSurfaceTime'),
        );
    }
}
