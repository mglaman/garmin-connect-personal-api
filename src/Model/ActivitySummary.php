<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The ActivitySummaryDTO schema.
 *
 * Generated from the ActivitySummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ActivitySummary
{
    public function __construct(
        /**
         * Unique identifier of the activity
         *
         * @var int|null
         */
        public ?int $activityId = null,
        /**
         * UUID of the activity
         *
         * @var Uuid|null
         */
        public ?Uuid $activityUUID = null,
        /**
         * Name of the activity
         *
         * @var string|null
         */
        public ?string $activityName = null,
        /**
         * User provided description of the activity
         *
         * @var string|null
         */
        public ?string $description = null,
        /**
         * Identifier of the user who owns the activity
         *
         * @var int|null
         */
        public ?int $userProfileId = null,
        /**
         * Identifier of the parent activity
         *
         * @var int|null
         */
        public ?int $parentId = null,
        /**
         * The parent name associated with the activity
         *
         * @var string|null
         */
        public ?string $parentName = null,
        /**
         * Indicates whether this activity is the parent of a multisport
         * activity.
         *
         * @var bool|null
         */
        public ?bool $isMultiSportParent = null,
        /**
         * Activity type for the activity, such as running, cycling, or
         * swimming
         *
         * @var ActivityType|null
         */
        public ?ActivityType $activityTypeDTO = null,
        /**
         * Event classification associated with the activity
         *
         * @var EventType|null
         */
        public ?EventType $eventTypeDTO = null,
        /**
         * Privacy settings for the activity
         *
         * @var AccessControlRule|null
         */
        public ?AccessControlRule $accessControlRuleDTO = null,
        /**
         * Time zone information used for the activity
         *
         * @var TimeZoneUnit|null
         */
        public ?TimeZoneUnit $timeZoneUnitDTO = null,
        /**
         * Activity metadata, including availability flags and related
         * identifiers
         *
         * @var Metadata|null
         */
        public ?Metadata $metadataDTO = null,
        /**
         * Summary measurements and statistics for the activity
         *
         * @var Summary|null
         */
        public ?Summary $summaryDTO = null,
        /**
         * Location name associated with the activity
         *
         * @var string|null
         */
        public ?string $locationName = null,
        /**
         * Dive-specific details recorded for the activity
         *
         * @var DiveInfo|null
         */
        public ?DiveInfo $diveInfo = null,
        /**
         * Summary measurements for the activity splits
         *
         * @var list<SplitSummary>|null
         */
        public ?array $splitSummaries = null,
        /**
         * Video game information associated with the activity
         *
         * @var VideoGameInfo|null
         */
        public ?VideoGameInfo $videoGameInfo = null,
        /**
         * Display unit preferences reported by the device
         *
         * @var DeviceDisplayUnits|null
         */
        public ?DeviceDisplayUnits $deviceDisplayUnitsDTO = null,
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
            activityId: Hydrator::int($data, 'activityId'),
            activityUUID: Hydrator::object($data, 'activityUUID', Uuid::fromArray(...)),
            activityName: Hydrator::string($data, 'activityName'),
            description: Hydrator::string($data, 'description'),
            userProfileId: Hydrator::int($data, 'userProfileId'),
            parentId: Hydrator::int($data, 'parentId'),
            parentName: Hydrator::string($data, 'parentName'),
            isMultiSportParent: Hydrator::bool($data, 'isMultiSportParent'),
            activityTypeDTO: Hydrator::object($data, 'activityTypeDTO', ActivityType::fromArray(...)),
            eventTypeDTO: Hydrator::object($data, 'eventTypeDTO', EventType::fromArray(...)),
            accessControlRuleDTO: Hydrator::object($data, 'accessControlRuleDTO', AccessControlRule::fromArray(...)),
            timeZoneUnitDTO: Hydrator::object($data, 'timeZoneUnitDTO', TimeZoneUnit::fromArray(...)),
            metadataDTO: Hydrator::object($data, 'metadataDTO', Metadata::fromArray(...)),
            summaryDTO: Hydrator::object($data, 'summaryDTO', Summary::fromArray(...)),
            locationName: Hydrator::string($data, 'locationName'),
            diveInfo: Hydrator::object($data, 'diveInfo', DiveInfo::fromArray(...)),
            splitSummaries: Hydrator::list($data, 'splitSummaries', SplitSummary::fromArray(...)),
            videoGameInfo: Hydrator::object($data, 'videoGameInfo', VideoGameInfo::fromArray(...)),
            deviceDisplayUnitsDTO: Hydrator::object($data, 'deviceDisplayUnitsDTO', DeviceDisplayUnits::fromArray(...)),
        );
    }
}
