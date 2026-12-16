<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The DailyNapDTO schema.
 *
 * Generated from the DailyNapDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailyNap
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfilePK = null,
        /**
         * @var int|null
         */
        public ?int $deviceId = null,
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * @var int|null
         */
        public ?int $napTimeSec = null,
        /**
         * Start of the nap, in UTC.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $napStartTimestampGMT = null,
        /**
         * End of the nap, in UTC.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $napEndTimestampGMT = null,
        /**
         * @var string|null
         */
        public ?string $napFeedback = null,
        /**
         * Numeric code identifying how the nap was recorded: 0=AUTOMATIC
         * (auto-detected by the device), 1=MANUAL_DEVICE (confirmed manually
         * on the device), 2 = MANUAL_GC.
         *
         * @var int|null
         */
        public ?int $napSource = null,
        /**
         * Timezone offset from UTC in minutes.
         *
         * @var int|null
         */
        public ?int $napStartTimeOffset = null,
        /**
         * Timezone offset from UTC in minutes.
         *
         * @var int|null
         */
        public ?int $napEndTimeOffset = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $createTimestampGMT = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $updateTimestampGMT = null,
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
            deviceId: Hydrator::int($data, 'deviceId'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            napTimeSec: Hydrator::int($data, 'napTimeSec'),
            napStartTimestampGMT: Hydrator::string($data, 'napStartTimestampGMT'),
            napEndTimestampGMT: Hydrator::string($data, 'napEndTimestampGMT'),
            napFeedback: Hydrator::string($data, 'napFeedback'),
            napSource: Hydrator::int($data, 'napSource'),
            napStartTimeOffset: Hydrator::int($data, 'napStartTimeOffset'),
            napEndTimeOffset: Hydrator::int($data, 'napEndTimeOffset'),
            createTimestampGMT: Hydrator::string($data, 'createTimestampGMT'),
            updateTimestampGMT: Hydrator::string($data, 'updateTimestampGMT'),
        );
    }
}
