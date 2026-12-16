<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Sleep need information.
 *
 * Generated from the SleepNeedDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SleepNeed
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfilePk = null,
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * @var int|null
         */
        public ?int $deviceId = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $timestampGmt = null,
        /**
         * Baseline sleep need.
         *
         * @var int|null
         */
        public ?int $baseline = null,
        /**
         * Actual/recommended sleep need.
         *
         * @var int|null
         */
        public ?int $actual = null,
        /**
         * @var string|null
         */
        public ?string $feedback = null,
        /**
         * Numeric code describing feedback relating recent training load to
         * the sleep need.
         *
         * @var string|null
         */
        public ?string $trainingFeedback = null,
        /**
         * Numeric code describing the adjustment applied to the baseline sleep
         * need based on recent sleep history.
         *
         * @var string|null
         */
        public ?string $sleepHistoryAdjustment = null,
        /**
         * Numeric code describing the adjustment applied to the baseline sleep
         * need based on HRV status.
         *
         * @var string|null
         */
        public ?string $hrvAdjustment = null,
        /**
         * Numeric code describing the adjustment applied to the baseline sleep
         * need based on naps taken.
         *
         * @var string|null
         */
        public ?string $napAdjustment = null,
        /**
         * Whether this sleep need value has already been displayed to the user
         * for the day.
         *
         * @var bool|null
         */
        public ?bool $displayedForTheDay = null,
        /**
         * Start of the recommended bedtime range, in minutes since midnight
         *
         * @var int|null
         */
        public ?int $recommendedBedtimeStartMins = null,
        /**
         * End of the recommended bedtime range, in minutes since midnight
         *
         * @var int|null
         */
        public ?int $recommendedBedtimeEndMins = null,
        /**
         * Whether the device used is the user's preferred activity tracker.
         *
         * @var bool|null
         */
        public ?bool $preferredActivityTracker = null,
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
            calendarDate: Hydrator::string($data, 'calendarDate'),
            deviceId: Hydrator::int($data, 'deviceId'),
            timestampGmt: Hydrator::string($data, 'timestampGmt'),
            baseline: Hydrator::int($data, 'baseline'),
            actual: Hydrator::int($data, 'actual'),
            feedback: Hydrator::string($data, 'feedback'),
            trainingFeedback: Hydrator::string($data, 'trainingFeedback'),
            sleepHistoryAdjustment: Hydrator::string($data, 'sleepHistoryAdjustment'),
            hrvAdjustment: Hydrator::string($data, 'hrvAdjustment'),
            napAdjustment: Hydrator::string($data, 'napAdjustment'),
            displayedForTheDay: Hydrator::bool($data, 'displayedForTheDay'),
            recommendedBedtimeStartMins: Hydrator::int($data, 'recommendedBedtimeStartMins'),
            recommendedBedtimeEndMins: Hydrator::int($data, 'recommendedBedtimeEndMins'),
            preferredActivityTracker: Hydrator::bool($data, 'preferredActivityTracker'),
        );
    }
}
