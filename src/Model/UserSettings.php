<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserSettingsDTO schema.
 *
 * Generated from the UserSettingsDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserSettings
{
    public function __construct(
        /**
         * The user's display name.
         *
         * @var string|null
         */
        public ?string $displayName = null,
        /**
         * The user's preferred locale.
         *
         * Example: 'en, fr, it'.
         *
         * @var string|null
         */
        public ?string $preferredLocale = null,
        /**
         * The user's preferred measurement system.
         *
         * Example: 'metric, statute_us, statute_uk'.
         *
         * @var string|null
         */
        public ?string $measurementSystem = null,
        /**
         * The user's preferred first day of the week.
         *
         * @var DayOfWeek|null
         */
        public ?DayOfWeek $firstDayOfWeek = null,
        /**
         * The user's preferred number format.
         *
         * Example: 'decimal_period, decimal_comma'.
         *
         * @var string|null
         */
        public ?string $numberFormat = null,
        /**
         * The user's preferred time format.
         *
         * @var UnitFormat|null
         */
        public ?UnitFormat $timeFormat = null,
        /**
         * The user's preferred date format.
         *
         * @var UnitFormat|null
         */
        public ?UnitFormat $dateFormat = null,
        /**
         * The user's preferred power format.
         *
         * @var UnitFormat|null
         */
        public ?UnitFormat $powerFormat = null,
        /**
         * The user's preferred heart rate format.
         *
         * @var UnitFormat|null
         */
        public ?UnitFormat $heartRateFormat = null,
        /**
         * The user's time zone.
         *
         * Example: 'gmt, America/Chicago, Atlantic/South_Georgia'.
         *
         * @var string|null
         */
        public ?string $timeZone = null,
        /**
         * The user's preferred hydration measurement unit.
         *
         * Example: 'cup, milliliter'.
         *
         * @var string|null
         */
        public ?string $hydrationMeasurementUnit = null,
        /**
         * @var list<HydrationContainer>|null
         */
        public ?array $hydrationContainers = null,
        /**
         * The user's preferred glucose measurement unit.
         *
         * Example: 'millimolesPerLitre, milligramsPerDecilitre'.
         *
         * @var string|null
         */
        public ?string $glucoseMeasurementUnit = null,
        /**
         * The user's preferred golf distance unit.
         *
         * Example: 'metric, statute_us, statute_uk'.
         *
         * @var string|null
         */
        public ?string $golfDistanceUnit = null,
        /**
         * The user's preferred golf elevation unit.
         *
         * @var string|null
         */
        public ?string $golfElevationUnit = null,
        /**
         * The user's preferred golf speed unit.
         *
         * @var string|null
         */
        public ?string $golfSpeedUnit = null,
        /**
         * Indicates whether the wheelchair mode is enabled.
         *
         * @var bool|null
         */
        public ?bool $wheelchairModeEnabled = null,
        /**
         * The days of the week the user is available for training.
         *
         * @var list<string>|null
         */
        public ?array $availableTrainingDays = null,
        /**
         * The days of the week the user prefers for long training sessions.
         *
         * @var list<string>|null
         */
        public ?array $preferredLongTrainingDays = null,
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
            displayName: Hydrator::string($data, 'displayName'),
            preferredLocale: Hydrator::string($data, 'preferredLocale'),
            measurementSystem: Hydrator::string($data, 'measurementSystem'),
            firstDayOfWeek: Hydrator::object($data, 'firstDayOfWeek', DayOfWeek::fromArray(...)),
            numberFormat: Hydrator::string($data, 'numberFormat'),
            timeFormat: Hydrator::object($data, 'timeFormat', UnitFormat::fromArray(...)),
            dateFormat: Hydrator::object($data, 'dateFormat', UnitFormat::fromArray(...)),
            powerFormat: Hydrator::object($data, 'powerFormat', UnitFormat::fromArray(...)),
            heartRateFormat: Hydrator::object($data, 'heartRateFormat', UnitFormat::fromArray(...)),
            timeZone: Hydrator::string($data, 'timeZone'),
            hydrationMeasurementUnit: Hydrator::string($data, 'hydrationMeasurementUnit'),
            hydrationContainers: Hydrator::list($data, 'hydrationContainers', HydrationContainer::fromArray(...)),
            glucoseMeasurementUnit: Hydrator::string($data, 'glucoseMeasurementUnit'),
            golfDistanceUnit: Hydrator::string($data, 'golfDistanceUnit'),
            golfElevationUnit: Hydrator::string($data, 'golfElevationUnit'),
            golfSpeedUnit: Hydrator::string($data, 'golfSpeedUnit'),
            wheelchairModeEnabled: Hydrator::bool($data, 'wheelchairModeEnabled'),
            availableTrainingDays: Hydrator::strings($data, 'availableTrainingDays'),
            preferredLongTrainingDays: Hydrator::strings($data, 'preferredLongTrainingDays'),
        );
    }
}
