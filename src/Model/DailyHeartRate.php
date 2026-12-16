<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The DailyHeartRateDTO schema.
 *
 * Generated from the DailyHeartRateDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailyHeartRate
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfilePK = null,
        /**
         * @var ConnectDate|null
         */
        public ?ConnectDate $calendarDate = null,
        /**
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $startTimestampGMT = null,
        /**
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $endTimestampGMT = null,
        /**
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $startTimestampLocal = null,
        /**
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $endTimestampLocal = null,
        /**
         * @var int|null
         */
        public ?int $maxHeartRate = null,
        /**
         * @var int|null
         */
        public ?int $minHeartRate = null,
        /**
         * @var int|null
         */
        public ?int $restingHeartRate = null,
        /**
         * @var int|null
         */
        public ?int $lastSevenDaysAvgRestingHeartRate = null,
        /**
         * High heart rate threshold, above which readings are flagged as
         * abnormal.
         *
         * @var int|null
         */
        public ?int $abnormalHrThresholdValue = null,
        /**
         * Low heart rate threshold, below which readings are flagged as
         * abnormal.
         *
         * @var int|null
         */
        public ?int $lowAbnormalHrThresholdValue = null,
        /**
         * Raw heart rate readings flagged as abnormal (above/below the
         * configured thresholds).
         *
         * @var list<list<mixed>>|null
         */
        public ?array $abnormalHRValuesArray = null,
        /**
         * @var list<HeartRateValueDescriptor>|null
         */
        public ?array $heartRateValueDescriptors = null,
        /**
         * @var list<list<mixed>>|null
         */
        public ?array $heartRateValues = null,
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
            calendarDate: Hydrator::object($data, 'calendarDate', ConnectDate::fromArray(...)),
            startTimestampGMT: Hydrator::object($data, 'startTimestampGMT', ConnectTimestamp::fromArray(...)),
            endTimestampGMT: Hydrator::object($data, 'endTimestampGMT', ConnectTimestamp::fromArray(...)),
            startTimestampLocal: Hydrator::object($data, 'startTimestampLocal', ConnectTimestamp::fromArray(...)),
            endTimestampLocal: Hydrator::object($data, 'endTimestampLocal', ConnectTimestamp::fromArray(...)),
            maxHeartRate: Hydrator::int($data, 'maxHeartRate'),
            minHeartRate: Hydrator::int($data, 'minHeartRate'),
            restingHeartRate: Hydrator::int($data, 'restingHeartRate'),
            lastSevenDaysAvgRestingHeartRate: Hydrator::int($data, 'lastSevenDaysAvgRestingHeartRate'),
            abnormalHrThresholdValue: Hydrator::int($data, 'abnormalHrThresholdValue'),
            lowAbnormalHrThresholdValue: Hydrator::int($data, 'lowAbnormalHrThresholdValue'),
            abnormalHRValuesArray: Hydrator::rows($data, 'abnormalHRValuesArray'),
            heartRateValueDescriptors: Hydrator::list($data, 'heartRateValueDescriptors', HeartRateValueDescriptor::fromArray(...)),
            heartRateValues: Hydrator::rows($data, 'heartRateValues'),
        );
    }
}
