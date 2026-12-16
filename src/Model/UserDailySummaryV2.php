<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * A user's daily summary. Related fields are grouped together (see
 * each nested object's schema for more details). Unless otherwise
 * noted, the following conventions are observed:
 *
 * * Dates and timestamps are given as unqualified (no timezone)
 * ISO-8601 strings; durations are given as integer milliseconds.
 * * Decimal values are rounded to 2 decimal places.
 *
 * Generated from the UserDailySummaryV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserDailySummaryV2
{
    public function __construct(
        /**
         * Format: uuid. Example: '123e4567-e89b-12d3-a456-426655440000'.
         *
         * @var string|null
         */
        public ?string $uuid = null,
        /**
         * Example: 987654321.
         *
         * @var int|null
         */
        public ?int $userProfilePk = null,
        /**
         * Format: date. Example: '2023-10-09'.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * The programmatic source of this summary. Values are case
         * insensitive.
         *
         * One of: garmin, fitbit. Example: 'garmin'.
         *
         * @var string|null
         */
        public ?string $source = null,
        /**
         * Whether or not wellness data is reflected in this user daily
         * summary.
         *
         * @var bool|null
         */
        public ?bool $includesWellnessData = null,
        /**
         * Whether or not activity data is reflected in this user daily
         * summary.
         *
         * @var bool|null
         */
        public ?bool $includesActivityData = null,
        /**
         * @var WellnessChronologyV2|null
         */
        public ?WellnessChronologyV2 $wellnessChronology = null,
        /**
         * @var MovementV2|null
         */
        public ?MovementV2 $movement = null,
        /**
         * @var CaloriesV2|null
         */
        public ?CaloriesV2 $calories = null,
        /**
         * @var HeartRateV2|null
         */
        public ?HeartRateV2 $heartRate = null,
        /**
         * @var IntensityMinutesV2|null
         */
        public ?IntensityMinutesV2 $intensityMinutes = null,
        /**
         * @var StressV2|null
         */
        public ?StressV2 $stress = null,
        /**
         * @var BodyBatteryV2|null
         */
        public ?BodyBatteryV2 $bodyBattery = null,
        /**
         * @var HydrationV2|null
         */
        public ?HydrationV2 $hydration = null,
        /**
         * @var RespirationV2|null
         */
        public ?RespirationV2 $respiration = null,
        /**
         * @var PulseOxV2|null
         */
        public ?PulseOxV2 $pulseOx = null,
        /**
         * @var JetLagV2|null
         */
        public ?JetLagV2 $jetLag = null,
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
            uuid: Hydrator::string($data, 'uuid'),
            userProfilePk: Hydrator::int($data, 'userProfilePk'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            source: Hydrator::string($data, 'source'),
            includesWellnessData: Hydrator::bool($data, 'includesWellnessData'),
            includesActivityData: Hydrator::bool($data, 'includesActivityData'),
            wellnessChronology: Hydrator::object($data, 'wellnessChronology', WellnessChronologyV2::fromArray(...)),
            movement: Hydrator::object($data, 'movement', MovementV2::fromArray(...)),
            calories: Hydrator::object($data, 'calories', CaloriesV2::fromArray(...)),
            heartRate: Hydrator::object($data, 'heartRate', HeartRateV2::fromArray(...)),
            intensityMinutes: Hydrator::object($data, 'intensityMinutes', IntensityMinutesV2::fromArray(...)),
            stress: Hydrator::object($data, 'stress', StressV2::fromArray(...)),
            bodyBattery: Hydrator::object($data, 'bodyBattery', BodyBatteryV2::fromArray(...)),
            hydration: Hydrator::object($data, 'hydration', HydrationV2::fromArray(...)),
            respiration: Hydrator::object($data, 'respiration', RespirationV2::fromArray(...)),
            pulseOx: Hydrator::object($data, 'pulseOx', PulseOxV2::fromArray(...)),
            jetLag: Hydrator::object($data, 'jetLag', JetLagV2::fromArray(...)),
        );
    }
}
