<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The DailySpO2AndAcclimationDTO schema.
 *
 * Generated from the DailySpO2AndAcclimationDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailySpO2AndAcclimation
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfilePK = null,
        /**
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $startTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $endTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $startTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $endTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepStartTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepEndTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepStartTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepEndTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $tomorrowSleepStartTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $tomorrowSleepEndTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $tomorrowSleepStartTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $tomorrowSleepEndTimestampLocal = null,
        /**
         * Average blood oxygen saturation (SpO2) percentage measured during
         * the reporting window.
         *
         * @var float|null
         */
        public ?float $averageSpO2 = null,
        /**
         * Lowest blood oxygen saturation (SpO2) percentage measured during the
         * reporting window.
         *
         * @var int|null
         */
        public ?int $lowestSpO2 = null,
        /**
         * Average SpO2 percentage over the trailing 7 days, used as a baseline
         * for acclimation comparison.
         *
         * @var float|null
         */
        public ?float $lastSevenDaysAvgSpO2 = null,
        /**
         * Most recent SpO2 reading percentage.
         *
         * @var int|null
         */
        public ?int $latestSpO2 = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator! Timestamp,
         * in UTC, of the most recent SpO2 reading.
         *
         * @var string|null
         */
        public ?string $latestSpO2TimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator! Timestamp,
         * in the user's local timezone, of the most recent SpO2 reading.
         *
         * @var string|null
         */
        public ?string $latestSpO2TimestampLocal = null,
        /**
         * @var float|null
         */
        public ?float $avgSleepSpO2 = null,
        /**
         * @var float|null
         */
        public ?float $avgTomorrowSleepSpO2 = null,
        /**
         * @var list<SPO2ValueDescriptor>|null
         */
        public ?array $spO2SingleValuesDescriptorList = null,
        /**
         * Raw individual SpO2 readings for the day; each inner array is a row
         * described by spO2SingleValuesDescriptorList.
         *
         * @var list<list<mixed>>|null
         */
        public ?array $spO2SingleValues = null,
        /**
         * Column descriptors (index + key) describing the layout of each row
         * in spO2HourlyAverages (timestamp, spo2Level,
         * monitoringEnvironmentLevel).
         *
         * @var list<SPO2AcclimationValueDescriptor>|null
         */
        public ?array $spO2HourlyAveragesDescriptorList = null,
        /**
         * Hourly-averaged SpO2 acclimation readings; each inner array is a row
         * described by spO2HourlyAveragesDescriptorList.
         *
         * @var list<list<mixed>>|null
         */
        public ?array $spO2HourlyAverages = null,
        /**
         * Column descriptors (index + key) describing the layout of each row
         * in monitoringEnvironmentValues (timestamp,
         * monitoringEnvironmentLevel).
         *
         * @var list<MonitoringEnvironmentValueDescriptor>|null
         */
        public ?array $monitoringEnvironmentValuesDescriptorList = null,
        /**
         * Raw monitoring-environment level readings; each inner array is a row
         * described by monitoringEnvironmentValuesDescriptorList.
         *
         * @var list<list<mixed>>|null
         */
        public ?array $monitoringEnvironmentValues = null,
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
            userProfilePK: Hydrator::int($data, 'userProfilePK'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            startTimestampGMT: Hydrator::string($data, 'startTimestampGMT'),
            endTimestampGMT: Hydrator::string($data, 'endTimestampGMT'),
            startTimestampLocal: Hydrator::string($data, 'startTimestampLocal'),
            endTimestampLocal: Hydrator::string($data, 'endTimestampLocal'),
            sleepStartTimestampGMT: Hydrator::string($data, 'sleepStartTimestampGMT'),
            sleepEndTimestampGMT: Hydrator::string($data, 'sleepEndTimestampGMT'),
            sleepStartTimestampLocal: Hydrator::string($data, 'sleepStartTimestampLocal'),
            sleepEndTimestampLocal: Hydrator::string($data, 'sleepEndTimestampLocal'),
            tomorrowSleepStartTimestampGMT: Hydrator::string($data, 'tomorrowSleepStartTimestampGMT'),
            tomorrowSleepEndTimestampGMT: Hydrator::string($data, 'tomorrowSleepEndTimestampGMT'),
            tomorrowSleepStartTimestampLocal: Hydrator::string($data, 'tomorrowSleepStartTimestampLocal'),
            tomorrowSleepEndTimestampLocal: Hydrator::string($data, 'tomorrowSleepEndTimestampLocal'),
            averageSpO2: Hydrator::float($data, 'averageSpO2'),
            lowestSpO2: Hydrator::int($data, 'lowestSpO2'),
            lastSevenDaysAvgSpO2: Hydrator::float($data, 'lastSevenDaysAvgSpO2'),
            latestSpO2: Hydrator::int($data, 'latestSpO2'),
            latestSpO2TimestampGMT: Hydrator::string($data, 'latestSpO2TimestampGMT'),
            latestSpO2TimestampLocal: Hydrator::string($data, 'latestSpO2TimestampLocal'),
            avgSleepSpO2: Hydrator::float($data, 'avgSleepSpO2'),
            avgTomorrowSleepSpO2: Hydrator::float($data, 'avgTomorrowSleepSpO2'),
            spO2SingleValuesDescriptorList: Hydrator::list($data, 'spO2SingleValuesDescriptorList', SPO2ValueDescriptor::fromArray(...)),
            spO2SingleValues: Hydrator::rows($data, 'spO2SingleValues'),
            spO2HourlyAveragesDescriptorList: Hydrator::list($data, 'spO2HourlyAveragesDescriptorList', SPO2AcclimationValueDescriptor::fromArray(...)),
            spO2HourlyAverages: Hydrator::rows($data, 'spO2HourlyAverages'),
            monitoringEnvironmentValuesDescriptorList: Hydrator::list($data, 'monitoringEnvironmentValuesDescriptorList', MonitoringEnvironmentValueDescriptor::fromArray(...)),
            monitoringEnvironmentValues: Hydrator::rows($data, 'monitoringEnvironmentValues'),
        );
    }
}
