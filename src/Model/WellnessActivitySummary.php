<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The WellnessActivitySummaryDTO schema.
 *
 * Generated from the WellnessActivitySummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class WellnessActivitySummary
{
    public function __construct(
        /**
         * The primary key of the user profile this summary belongs to.
         *
         * @var int|null
         */
        public ?int $userProfilePk = null,
        /**
         * The UUID of the wellness activity.
         *
         * @var GarminUuid|null
         */
        public ?GarminUuid $activityUuid = null,
        /**
         * The calendar date of the wellness activity summary.
         *
         * @var ConnectDate|null
         */
        public ?ConnectDate $calendarDate = null,
        /**
         * The value belonging to the access control rule associated with this
         * activity summary. 1=public, 2=private, 3=shared with subscribers,
         * 4=shared with group.
         *
         * @var int|null
         */
        public ?int $rulePK = null,
        /**
         * The name of the wellness activity.
         *
         * @var string|null
         */
        public ?string $activityName = null,
        /**
         * Additional notes about the wellness activity.
         *
         * @var string|null
         */
        public ?string $notes = null,
        /**
         * The type of the wellness activity.
         *
         * One of: UNKNOWN, HEALTH_MONITORING.
         *
         * @var string|null
         */
        public ?string $wellnessActivityType = null,
        /**
         * The start timestamp of the wellness activity in the GMT timezone.
         *
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $startTimestampGMT = null,
        /**
         * The end timestamp of the wellness activity in the GMT timezone.
         *
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $endTimestampGMT = null,
        /**
         * The start timestamp of the wellness activity in the local timezone
         * of the user that generated the activity.
         *
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $startTimestampLocal = null,
        /**
         * The end timestamp of the wellness activity in the local timezone of
         * the user that generated the activity.
         *
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $endTimestampLocal = null,
        /**
         * List of summary statistics for each metric type recorded during this
         * activity.
         *
         * @var list<SummaryTypeData>|null
         */
        public ?array $summaryTypeDataList = null,
        /**
         * List of time-in-zone recorded during this activity.
         *
         * @var list<TimeInZone>|null
         */
        public ?array $timeInZoneList = null,
        /**
         * Metadata about the device that recorded this activity.
         *
         * @var DeviceMetaData|null
         */
        public ?DeviceMetaData $deviceMetaData = null,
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
            userProfilePk: Hydrator::int($data, 'userProfilePk'),
            activityUuid: Hydrator::object($data, 'activityUuid', GarminUuid::fromArray(...)),
            calendarDate: Hydrator::object($data, 'calendarDate', ConnectDate::fromArray(...)),
            rulePK: Hydrator::int($data, 'rulePK'),
            activityName: Hydrator::string($data, 'activityName'),
            notes: Hydrator::string($data, 'notes'),
            wellnessActivityType: Hydrator::string($data, 'wellnessActivityType'),
            startTimestampGMT: Hydrator::object($data, 'startTimestampGMT', ConnectTimestamp::fromArray(...)),
            endTimestampGMT: Hydrator::object($data, 'endTimestampGMT', ConnectTimestamp::fromArray(...)),
            startTimestampLocal: Hydrator::object($data, 'startTimestampLocal', ConnectTimestamp::fromArray(...)),
            endTimestampLocal: Hydrator::object($data, 'endTimestampLocal', ConnectTimestamp::fromArray(...)),
            summaryTypeDataList: Hydrator::list($data, 'summaryTypeDataList', SummaryTypeData::fromArray(...)),
            timeInZoneList: Hydrator::list($data, 'timeInZoneList', TimeInZone::fromArray(...)),
            deviceMetaData: Hydrator::object($data, 'deviceMetaData', DeviceMetaData::fromArray(...)),
        );
    }
}
