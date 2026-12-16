<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The MetadataDTO schema.
 *
 * Generated from the MetadataDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class Metadata
{
    public function __construct(
        /**
         * Indicates whether the activity's recorded data has not been edited
         * since it was uploaded. False when activity data has been modified,
         * such as by trimming or manually adjusting recorded data.
         *
         * @var bool|null
         */
        public ?bool $isOriginal = null,
        /**
         * @var ApplicationFormat|null
         */
        public ?ApplicationFormat $fileFormat = null,
        /**
         * ISO 8601 timestamp in UTC, represented without a GMT offset or
         * trailing 'Z'
         *
         * Example: '2022-08-10T09:47:59.031'.
         *
         * @var string|null
         */
        public ?string $lastUpdateDate = null,
        /**
         * ISO 8601 timestamp in UTC, represented without a GMT offset or
         * trailing 'Z'
         *
         * Example: '2022-08-10T09:47:59.031'.
         *
         * @var string|null
         */
        public ?string $uploadedDate = null,
        /**
         * URL of a video uploaded by the user and associated with the
         * activity. Null when no video is associated with the activity.
         *
         * @var string|null
         */
        public ?string $videoUrl = null,
        /**
         * @var UserInfo|null
         */
        public ?UserInfo $userInfoDto = null,
        /**
         * Activity identifiers of a multisport activity's child activities,
         * ordered by when each child activity occurred
         *
         * @var list<int>|null
         */
        public ?array $childIds = null,
        /**
         * Activity types of a multisport activity's child activities, ordered
         * by when each child activity occurred
         *
         * @var list<string>|null
         */
        public ?array $childActivityTypes = null,
        /**
         * Includes all sensors and accessories associated with activity.
         *
         * @var list<SensorInfo>|null
         */
        public ?array $sensors = null,
        /**
         * All images uploaded by the user for this activity
         *
         * @var list<ActivityImage>|null
         */
        public ?array $activityImages = null,
        /**
         * Manufacturer that produced the uploaded activity file
         *
         * @var string|null
         */
        public ?string $manufacturer = null,
        /**
         * Total number of laps in the activity, or total number of dives for
         * some apnea dive activities
         *
         * @var int|null
         */
        public ?int $lapCount = null,
        /**
         * Highest e-bike assist mode observed during the activity
         *
         * @var int|null
         */
        public ?int $eBikeMaxAssistModes = null,
        /**
         * Total e-bike battery usage for the entire activity, in percentage
         * points
         *
         * @var int|null
         */
        public ?int $eBikeBatteryUsage = null,
        /**
         * E-bike battery level at the end of the activity, as a percentage
         *
         * @var int|null
         */
        public ?int $eBikeBatteryRemaining = null,
        /**
         * E-bike assist mode identifiers and names recorded during the
         * activity. Entries without an identifier or with a blank name are
         * excluded.
         *
         * @var list<EBikeAssistModeInfo>|null
         */
        public ?array $eBikeAssistModeInfoDTOList = null,
        /**
         * Indicates whether wind data was used to determine running power for
         * the activity; null when wind is not enabled for running power on the
         * device.
         *
         * @var bool|null
         */
        public ?bool $hasRunPowerWindData = null,
        /**
         * @var CalendarEventInfo|null
         */
        public ?CalendarEventInfo $calendarEventInfo = null,
        /**
         * Indicates whether the activity was performed in wheelchair mode or
         * includes a wheelchair exercise workout.
         *
         * @var bool|null
         */
        public ?bool $isWheelchair = null,
        /**
         * Specialized category identifiers for the activity's associated
         * workout. Multiple categories may be returned.
         *
         * @var list<string>|null
         */
        public ?array $specializedWorkoutCategories = null,
        /**
         * Indicates whether the activity is part of an Epic.
         *
         * @var bool|null
         */
        public ?bool $hasMultiDayActivities = null,
        /**
         * Indicates whether the activity is a personal record.
         *
         * @var bool|null
         */
        public ?bool $personalRecord = null,
        /**
         * Indicates whether the activity's coordinates use the GCJ-02
         * coordinate system, commonly used for mapping in China.
         *
         * @var bool|null
         */
        public ?bool $gcj02 = null,
        /**
         * Indicates whether the user enabled wind data for running power
         * calculations in the device's training settings.
         *
         * @var bool|null
         */
        public ?bool $runPowerWindDataEnabled = null,
        /**
         * Indicates whether the activity has been trimmed to remove part of
         * the original recording.
         *
         * @var bool|null
         */
        public ?bool $trimmed = null,
        /**
         * Indicates whether the activity is identified as manually entered
         * rather than recorded by a device.
         *
         * @var bool|null
         */
        public ?bool $manualActivity = null,
        /**
         * Indicates whether corrected elevation data is used for the activity.
         * Set during upload according to device capabilities and the upload's
         * correction setting; users can also toggle it later.
         *
         * @var bool|null
         */
        public ?bool $elevationCorrected = null,
        /**
         * True when calories were calculated because no calorie measurement
         * was available; the estimate uses activity type, user weight,
         * duration, and distance when available.
         *
         * @var bool|null
         */
        public ?bool $autoCalcCalories = null,
        /**
         * Indicates whether the user marked their activity as a favorite.
         *
         * @var bool|null
         */
        public ?bool $favorite = null,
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
            isOriginal: Hydrator::bool($data, 'isOriginal'),
            fileFormat: Hydrator::object($data, 'fileFormat', ApplicationFormat::fromArray(...)),
            lastUpdateDate: Hydrator::string($data, 'lastUpdateDate'),
            uploadedDate: Hydrator::string($data, 'uploadedDate'),
            videoUrl: Hydrator::string($data, 'videoUrl'),
            userInfoDto: Hydrator::object($data, 'userInfoDto', UserInfo::fromArray(...)),
            childIds: Hydrator::ints($data, 'childIds'),
            childActivityTypes: Hydrator::strings($data, 'childActivityTypes'),
            sensors: Hydrator::list($data, 'sensors', SensorInfo::fromArray(...)),
            activityImages: Hydrator::list($data, 'activityImages', ActivityImage::fromArray(...)),
            manufacturer: Hydrator::string($data, 'manufacturer'),
            lapCount: Hydrator::int($data, 'lapCount'),
            eBikeMaxAssistModes: Hydrator::int($data, 'eBikeMaxAssistModes'),
            eBikeBatteryUsage: Hydrator::int($data, 'eBikeBatteryUsage'),
            eBikeBatteryRemaining: Hydrator::int($data, 'eBikeBatteryRemaining'),
            eBikeAssistModeInfoDTOList: Hydrator::list($data, 'eBikeAssistModeInfoDTOList', EBikeAssistModeInfo::fromArray(...)),
            hasRunPowerWindData: Hydrator::bool($data, 'hasRunPowerWindData'),
            calendarEventInfo: Hydrator::object($data, 'calendarEventInfo', CalendarEventInfo::fromArray(...)),
            isWheelchair: Hydrator::bool($data, 'isWheelchair'),
            specializedWorkoutCategories: Hydrator::strings($data, 'specializedWorkoutCategories'),
            hasMultiDayActivities: Hydrator::bool($data, 'hasMultiDayActivities'),
            personalRecord: Hydrator::bool($data, 'personalRecord'),
            gcj02: Hydrator::bool($data, 'gcj02'),
            runPowerWindDataEnabled: Hydrator::bool($data, 'runPowerWindDataEnabled'),
            trimmed: Hydrator::bool($data, 'trimmed'),
            manualActivity: Hydrator::bool($data, 'manualActivity'),
            elevationCorrected: Hydrator::bool($data, 'elevationCorrected'),
            autoCalcCalories: Hydrator::bool($data, 'autoCalcCalories'),
            favorite: Hydrator::bool($data, 'favorite'),
        );
    }
}
