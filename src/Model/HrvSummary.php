<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Overnight HRV summary data
 *
 * Generated from the HrvSummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HrvSummary
{
    public function __construct(
        /**
         * simple date in the YYYY-MM-DD format
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * average HRV value for the last 7 days
         *
         * @var int|null
         */
        public ?int $weeklyAvg = null,
        /**
         * average overnight HRV value
         *
         * @var int|null
         */
        public ?int $lastNightAvg = null,
        /**
         * highest overnight average HRV value over a 5-minute period
         *
         * @var int|null
         */
        public ?int $lastNight5MinHigh = null,
        /**
         * @var BaselineScore|null
         */
        public ?BaselineScore $baseline = null,
        /**
         * HRV status
         *
         * One of: NONE, POOR, LOW, UNBALANCED, BALANCED, INVALID.
         *
         * @var string|null
         */
        public ?string $status = null,
        /**
         * One of: NONE, ONBOARDING_1, ONBOARDING_2, HRV_POOR_1, HRV_POOR_2,
         * HRV_POOR_3, HRV_POOR_4, HRV_POOR_5, HRV_POOR_6, HRV_POOR_7,
         * HRV_POOR_8, HRV_LOW_1, HRV_LOW_2, HRV_LOW_3, HRV_LOW_4, HRV_LOW_5,
         * HRV_LOW_6, HRV_LOW_7, HRV_UNBALANCED_1, HRV_UNBALANCED_2,
         * HRV_UNBALANCED_3, HRV_UNBALANCED_4, HRV_UNBALANCED_5,
         * HRV_UNBALANCED_6, HRV_UNBALANCED_7, HRV_UNBALANCED_8,
         * HRV_UNBALANCED_9, HRV_UNBALANCED_10, HRV_UNBALANCED_11,
         * HRV_UNBALANCED_12, HRV_BALANCED_1, HRV_BALANCED_2, HRV_BALANCED_3,
         * HRV_BALANCED_4, HRV_BALANCED_5, HRV_BALANCED_6, HRV_BALANCED_7,
         * HRV_BALANCED_8, INVALID.
         *
         * @var string|null
         */
        public ?string $feedbackPhrase = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $createTimeStamp = null,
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
            calendarDate: Hydrator::string($data, 'calendarDate'),
            weeklyAvg: Hydrator::int($data, 'weeklyAvg'),
            lastNightAvg: Hydrator::int($data, 'lastNightAvg'),
            lastNight5MinHigh: Hydrator::int($data, 'lastNight5MinHigh'),
            baseline: Hydrator::object($data, 'baseline', BaselineScore::fromArray(...)),
            status: Hydrator::string($data, 'status'),
            feedbackPhrase: Hydrator::string($data, 'feedbackPhrase'),
            createTimeStamp: Hydrator::string($data, 'createTimeStamp'),
        );
    }
}
