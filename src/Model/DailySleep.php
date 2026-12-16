<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The DailySleepDTO schema.
 *
 * Generated from the DailySleepDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailySleep
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $id = null,
        /**
         * @var int|null
         */
        public ?int $userProfilePK = null,
        /**
         * Calendar date the sleep is associated with, in yyyy-MM-dd format.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * Total measured sleep time in seconds, excluding naps.
         *
         * @var int|null
         */
        public ?int $sleepTimeSeconds = null,
        /**
         * Sum, in seconds, of all naps recorded for this calendar date.
         *
         * @var int|null
         */
        public ?int $napTimeSeconds = null,
        /**
         * Whether the sleep window has been confirmed.
         *
         * @var bool|null
         */
        public ?bool $sleepWindowConfirmed = null,
        /**
         * Type of the sleep window was confirmed. One of: unconfirmed,
         * device_confirmed, manually_confirmed, auto_confirmed,
         * auto_confirmed_final, off_wrist, enhanced_confirmed,
         * enhanced_confirmed_final.
         *
         * @var string|null
         */
        public ?string $sleepWindowConfirmationType = null,
        /**
         * Start of the confirmed/final sleep window, in UTC, in ms.
         *
         * @var int|null
         */
        public ?int $sleepStartTimestampGMT = null,
        /**
         * End of the confirmed/final sleep window, in UTC, in ms.
         *
         * @var int|null
         */
        public ?int $sleepEndTimestampGMT = null,
        /**
         * Start of the confirmed/final sleep window, in user's local timezone
         * offset, in ms.
         *
         * @var int|null
         */
        public ?int $sleepStartTimestampLocal = null,
        /**
         * End of the confirmed/final sleep window, in user's local timezone
         * offset, in ms.
         *
         * @var int|null
         */
        public ?int $sleepEndTimestampLocal = null,
        /**
         * Start of the auto-detected sleep window.
         *
         * @var int|null
         */
        public ?int $autoSleepStartTimestampGMT = null,
        /**
         * End of the auto-detected sleep window.
         *
         * @var int|null
         */
        public ?int $autoSleepEndTimestampGMT = null,
        /**
         * Sleep quality classification key (poor, average, good, excellent).
         *
         * @var string|null
         */
        public ?string $sleepQualityTypePK = null,
        /**
         * Sleep result classification key: 'bad', 'ok', or 'great'.
         *
         * @var string|null
         */
        public ?string $sleepResultTypePK = null,
        /**
         * Duration in seconds of sleep that could not be classified into deep,
         * light, REM, or awake levels.
         *
         * @var int|null
         */
        public ?int $unmeasurableSleepSeconds = null,
        /**
         * Duration in seconds spent in deep sleep.
         *
         * @var int|null
         */
        public ?int $deepSleepSeconds = null,
        /**
         * Duration in seconds spent in light sleep.
         *
         * @var int|null
         */
        public ?int $lightSleepSeconds = null,
        /**
         * Duration in seconds spent in REM sleep.
         *
         * @var int|null
         */
        public ?int $remSleepSeconds = null,
        /**
         * Duration in seconds spent awake during the sleep window.
         *
         * @var int|null
         */
        public ?int $awakeSleepSeconds = null,
        /**
         * Whether the device used to capture this sleep is capable of
         * detecting REM sleep.
         *
         * @var bool|null
         */
        public ?bool $deviceRemCapable = null,
        /**
         * Whether the sleep window/levels were computed by the device's sleep
         * algorithm.
         *
         * @var bool|null
         */
        public ?bool $sleepFromDevice = null,
        /**
         * @var float|null
         */
        public ?float $averageSpO2Value = null,
        /**
         * @var int|null
         */
        public ?int $lowestSpO2Value = null,
        /**
         * @var int|null
         */
        public ?int $highestSpO2Value = null,
        /**
         * Number of SpO2 readings that fell below the configured alert
         * threshold (spo2Threshold) during sleep.
         *
         * @var int|null
         */
        public ?int $numberOfEventsBelowThreshold = null,
        /**
         * @var float|null
         */
        public ?float $averageSpO2HRSleep = null,
        /**
         * SpO2 percentage alert threshold configured on the device.
         *
         * @var int|null
         */
        public ?int $spo2Threshold = null,
        /**
         * @var float|null
         */
        public ?float $averageRespirationValue = null,
        /**
         * @var float|null
         */
        public ?float $lowestRespirationValue = null,
        /**
         * @var float|null
         */
        public ?float $highestRespirationValue = null,
        /**
         * Number of times the user woke up during the sleep window.
         *
         * @var int|null
         */
        public ?int $awakeCount = null,
        /**
         * @var float|null
         */
        public ?float $avgSleepStress = null,
        /**
         * Age group of the user.
         *
         * One of: TEEN, YOUNG_ADULT, ADULT, SENIOR, UNDEFINED.
         *
         * @var string|null
         */
        public ?string $ageGroup = null,
        /**
         * @var float|null
         */
        public ?float $avgHeartRate = null,
        /**
         * Feedback categorization of the sleep score.
         *
         * One of: NONE, POSITIVE_HIGHLY_RECOVERING,
         * POSITIVE_OPTIMAL_STRUCTURE, POSITIVE_LONG_AND_RECOVERING,
         * POSITIVE_LONG_AND_DEEP, POSITIVE_LONG_AND_REFRESHING,
         * POSITIVE_LONG_AND_CONTINUOUS, POSITIVE_LONG_AND_CALM,
         * POSITIVE_RECOVERING, POSITIVE_DEEP, POSITIVE_REFRESHING,
         * POSITIVE_CONTINUOUS, POSITIVE_CALM, POSITIVE_SHORT_BUT_RECOVERING,
         * POSITIVE_SHORT_BUT_DEEP, POSITIVE_SHORT_BUT_REFRESHING,
         * POSITIVE_SHORT_BUT_CONTINUOUS, POSITIVE_SHORT_BUT_CALM,
         * NEGATIVE_LONG_BUT_NOT_RESTORATIVE, NEGATIVE_LONG_BUT_LIGHT,
         * NEGATIVE_LONG_BUT_NOT_REFRESHING, NEGATIVE_LONG_BUT_DISCONTINUOUS,
         * NEGATIVE_LONG_BUT_RESTLESS, NEGATIVE_LONG_BUT_POOR_QUALITY,
         * NEGATIVE_NOT_RESTORATIVE, NEGATIVE_LIGHT, NEGATIVE_NOT_REFRESHING,
         * NEGATIVE_DISCONTINUOUS, NEGATIVE_RESTLESS, NEGATIVE_POOR_STRUCTURE,
         * NEGATIVE_SHORT_AND_NONRECOVERING, NEGATIVE_SHORT_AND_POOR_STRUCTURE,
         * NEGATIVE_SHORT_AND_POOR_QUALITY, NEGATIVE_LONG_BUT_NOT_ENOUGH_REM,
         * NEGATIVE_LONG_BUT_TOO_MUCH_REM, NEGATIVE_NOT_ENOUGH_REM,
         * NEGATIVE_TOO_MUCH_REM, INVALID.
         *
         * @var string|null
         */
        public ?string $sleepScoreFeedback = null,
        /**
         * Insight categorization associated with the sleep score.
         *
         * One of: NONE, POSITIVE_ACCLIMATIZATION_IN_PROGRESS,
         * POSITIVE_STRESSFUL_DAY, POSITIVE_RESTFUL_DAY,
         * POSITIVE_RESTFUL_EVENING, POSITIVE_EXERCISE,
         * POSITIVE_DAILY_ACTIVITY, POSITIVE_LATE_BED_TIME,
         * NEGATIVE_ACCLIMATIZATION_IN_PROGRESS,
         * NEGATIVE_VERY_STRENUOUS_EXERCISE, NEGATIVE_LATE_STRENUOUS_EXERCISE,
         * NEGATIVE_STRENUOUS_EXERCISE, NEGATIVE_LATE_EXERCISE,
         * NEGATIVE_HIGHLY_STRESSFUL_DAY, NEGATIVE_STRESSFUL_DAY,
         * NEGATIVE_INACTIVE_DAY, NEGATIVE_LATE_BED_TIME, INVALID.
         *
         * @var string|null
         */
        public ?string $sleepScoreInsight = null,
        /**
         * Personalized insight associated with the sleep score.
         *
         * One of: NOT_AVAILABLE, EVENT_DAY_POS_EXCELLENT_SLEEP,
         * EVENT_DAY_POS_GOOD_SLEEP, EVENT_DAY_POS_FAIR_SLEEP_GOOD_DURATION,
         * EVENT_DAY_POS_FAIR_SLEEP_NOTGOOD_DURATION, EVENT_DAY_POS_POOR_SLEEP,
         * EVENT_DAY_NEG_GOOD_SLEEP, EVENT_DAY_NEG_FAIR_SLEEP_GOOD_DURATION,
         * EVENT_DAY_NEG_FAIR_SLEEP_NOTGOOD_DURATION, EVENT_DAY_NEG_POOR_SLEEP,
         * AFTER_EVENT_DAY_POS_EXCELLENT_OR_GOOD_SLEEP,
         * AFTER_EVENT_DAY_POS_FAIR_SLEEP_GOOD_DURATION,
         * AFTER_EVENT_DAY_POS_FAIR_SLEEP_NOTGOOD_DURATION,
         * AFTER_EVENT_DAY_POS_POOR_SLEEP, AFTER_EVENT_DAY_NEG_GOOD_SLEEP,
         * AFTER_EVENT_DAY_NEG_FAIR_SLEEP_GOOD_DURATION,
         * AFTER_EVENT_DAY_NEG_FAIR_SLEEP_NOTGOOD_DURATION,
         * AFTER_EVENT_DAY_NEG_POOR_SLEEP,
         * HARD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_STRENUOUS_CLOSE_BED,
         * HARD_EXERCISE_POS_FAIR_SLEEP_HARD_TO_STRENUOUS_CLOSE_BED,
         * HARD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_STRENUOUS_DURING_DAY,
         * HARD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_HARD_TO_STRENUOUS_DURING_DAY_OUTDOOR,
         * HARD_EXERCISE_POS_FAIR_SLEEP_HARD_TO_STRENUOUS_DURING_DAY_OUTDOOR,
         * HARD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_HARD_CLOSE_BED,
         * HARD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_HARD_DURING_DAY,
         * HARD_EXERCISE_POS_FAIR_SLEEP_HARD_TO_STRENUOUS_DURING_DAY,
         * HARD_EXERCISE_NEG_FAIR_OR_POOR_SLEEP_STRENUOUS,
         * HARD_EXERCISE_NEG_FAIR_OR_POOR_SLEEP_HARD_CLOSE_BED,
         * HARD_EXERCISE_NEG_FAIR_OR_POOR_SLEEP_HARD_DURING_DAY,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_RELAX_CLOSE_BED,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_ACTIVE_DAY,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_VIGOROUS_DURING_DAY_OUTDOOR,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_MODERATE_DURING_DAY_OUTDOOR,
         * MOD_EXERCISE_POS_FAIR_SLEEP_MOD_TO_VIG_DURING_DAY_OUTDOOR,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_VIGOROUS_CLOSE_BED,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_MODERATE_CLOSE_BED,
         * MOD_EXERCISE_POS_FAIR_SLEEP_MOD_TO_VIG_CLOSE_BED,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_VIGOROUS_DURING_DAY,
         * MOD_EXERCISE_POS_EXCELLENT_OR_GOOD_SLEEP_MODERATE_DURING_DAY,
         * MOD_EXERCISE_POS_FAIR_SLEEP_MOD_TO_VIG_DURING_DAY,
         * MOD_EXERCISE_NEG_FAIR_SLEEP_VIGOROUS_CLOSE_BED,
         * MOD_EXERCISE_NEG_POOR_SLEEP_VIGOROUS_CLOSE_BED,
         * MOD_EXERCISE_NEG_FAIR_SLEEP_MODERATE_CLOSE_BED,
         * MOD_EXERCISE_NEG_POOR_SLEEP_MODERATE_CLOSE_BED,
         * MOD_EXERCISE_NEG_FAIR_OR_POOR_SLEEP_INACTIVITY,
         * GENERAL_POS_EXCELLENT_OR_GOOD_SLEEP, GENERAL_POS_FAIR_OR_POOR_SLEEP,
         * GENERAL_NEG_EXCELLENT_OR_GOOD_SLEEP, GENERAL_NEG_FAIR_OR_POOR_SLEEP,
         * ALTITUDE_POS_EXCELLENT_OR_GOOD_SLEEP, ALTITUDE_POS_FAIR_SLEEP,
         * ALTITUDE_NEG_GOOD_OR_FAIR_SLEEP, ALTITUDE_NEG_FAIR_SLEEP,
         * ALTITUDE_NEG_POOR_SLEEP, JET_LAG_POS_EXCELLENT_SLEEP,
         * JET_LAG_POS_GOOD_SLEEP, JET_LAG_NEG_GOOD_SLEEP_POOR_RECOVERY,
         * JET_LAG_NEG_GOOD_SLEEP_UNBALANCED,
         * JET_LAG_NEG_GOOD_SLEEP_RESTLESS_OR_INTERRUPTED,
         * JET_LAG_POS_FAIR_SLEEP_GOOD_DURATION,
         * JET_LAG_POS_FAIR_OR_POOR_SLEEP_NOTGOOD_DURATION,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_GOOD_DURATION_POOR_RECOVERY,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_GOOD_DURATION_UNBALANCED,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_GOOD_DURATION_RESTLESS_OR_INTERRUPTED,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_GOOD_DURATION_POOR_QUALITY,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_NOTGOOD_DURATION_POOR_RECOVERY,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_NOTGOOD_DURATION_UNBALANCED,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_NOTGOOD_DURATION_RESTLESS_OR_INTERRUPTED,
         * JET_LAG_NEG_FAIR_OR_POOR_SLEEP_NOTGOOD_DURATION_POOR_QUALITY,
         * NAPPING_NEG_GOOD_SLEEP_GOOD_DURATION_INTERRUPTED,
         * NAPPING_NEG_GOOD_SLEEP_GOOD_DURATION_RESTLESS,
         * NAPPING_NEG_FAIR_SLEEP_GOOD_DURATION_UNBALANCED,
         * NAPPING_NEG_FAIR_SLEEP_GOOD_DURATION_INTERRUPTED,
         * NAPPING_NEG_FAIR_SLEEP_GOOD_DURATION_RESTLESS,
         * NAPPING_NEG_FAIR_SLEEP_GOOD_DURATION_POOR_QUALITY,
         * NAPPING_NEG_FAIR_SLEEP_NOTGOOD_DURATION_UNBALANCED,
         * NAPPING_NEG_FAIR_SLEEP_NOTGOOD_DURATION_INTERRUPTED,
         * NAPPING_NEG_FAIR_SLEEP_NOTGOOD_DURATION_RESTLESS,
         * NAPPING_NEG_FAIR_SLEEP_NOTGOOD_DURATION_POOR_QUALITY,
         * NAPPING_POS_POOR_SLEEP_NOTGOOD_DURATION,
         * NAPPING_NEG_POOR_SLEEP_UNBALANCED, NAPPING_NEG_POOR_SLEEP_DISTURBED,
         * NAPPING_NEG_POOR_SLEEP_POOR_QUALITY,
         * PREGNANCY_1TRIM_POS_GOOD_OR_WORSE_SLEEP_GOOD_DURATION,
         * PREGNANCY_1TRIM_NEG_GOOD_OR_WORSE_SLEEP_POOR_RECOVERY,
         * PREGNANCY_1TRIM_NEG_GOOD_OR_WORSE_SLEEP_LOW_DEEP,
         * PREGNANCY_1TRIM_NEG_GOOD_OR_WORSE_SLEEP_INTERRUPTED,
         * PREGNANCY_1TRIM_NEG_GOOD_OR_WORSE_SLEEP_RESTLESS,
         * PREGNANCY_1TRIM_NEG_GOOD_OR_WORSE_SLEEP_GOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_1TRIM_NEG_GOOD_OR_WORSE_SLEEP_NOTGOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_2TRIM_POS_GOOD_OR_WORSE_SLEEP_GOOD_DURATION,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_POOR_RECOVERY,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_LOW_DEEP,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_LOW_REM,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_INTERRUPTED,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_RESTLESS,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_GOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_2TRIM_NEG_GOOD_OR_WORSE_SLEEP_NOTGOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_3TRIM_POS_GOOD_OR_WORSE_SLEEP_GOOD_DURATION,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_POOR_RECOVERY,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_LOW_DEEP,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_LOW_REM,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_INTERRUPTED,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_RESTLESS,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_GOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_3TRIM_NEG_GOOD_OR_WORSE_SLEEP_NOTGOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_POSTP_POS_EXCELLENT_OR_WORSE_SLEEP_GOOD_RECOVERY,
         * PREGNANCY_POSTP_POS_GOOD_OR_WORSE_SLEEP_HIGH_DEEP,
         * PREGNANCY_POSTP_POS_GOOD_OR_WORSE_SLEEP_HIGH_REM,
         * PREGNANCY_POSTP_NEG_GOOD_OR_WORSE_SLEEP_POOR_RECOVERY,
         * PREGNANCY_POSTP_NEG_GOOD_OR_WORSE_SLEEP_HIGH_INTERRUPTED,
         * PREGNANCY_POSTP_NEG_GOOD_OR_WORSE_SLEEP_GOOD_DURATION_POOR_QUALITY,
         * PREGNANCY_POSTP_NEG_GOOD_OR_WORSE_SLEEP_NOTGOOD_DURATION_POOR_QUALITY,
         * RHYTHM_POS_EXCELLENT_SLEEP_EXCELLENT_TIMING,
         * RHYTHM_POS_EXCELLENT_SLEEP_GOOD_TIMING,
         * RHYTHM_POS_GOOD_SLEEP_EXCELLENT_TIMING,
         * RHYTHM_POS_GOOD_SLEEP_GOOD_TIMING,
         * RHYTHM_POS_FAIR_OR_POOR_SLEEP_EXCELLENT_TIMING,
         * RHYTHM_POS_FAIR_OR_POOR_SLEEP_GOOD_TIMING,
         * RHYTHM_NEG_GOOD_SLEEP_REALLY_LATE_TIMING,
         * RHYTHM_NEG_FAIR_SLEEP_REALLY_LATE_TIMING,
         * RHYTHM_NEG_FAIR_SLEEP_LATE_TIMING,
         * RHYTHM_NEG_POOR_SLEEP_REALLY_LATE_TIMING,
         * RHYTHM_NEG_POOR_SLEEP_LATE_TIMING,
         * STRESS_POS_EXCELLENT_OR_GOOD_SLEEP_VERY_RESTFUL_DAY,
         * STRESS_POS_EXCELLENT_OR_GOOD_SLEEP_RESTFUL_DAY,
         * STRESS_POS_FAIR_OR_POOR_SLEEP_RESTFUL_DAY,
         * STRESS_POS_EXCELLENT_OR_GOOD_SLEEP_RESTFUL_EVENING,
         * STRESS_POS_FAIR_OR_POOR_SLEEP_RESTFUL_EVENING,
         * STRESS_POS_EXCELLENT_OR_GOOD_SLEEP_VERY_STRESSFUL_DAY,
         * STRESS_NEG_GOOD_OR_FAIR_SLEEP_VERY_STRESSFUL_DAY,
         * STRESS_NEG_POOR_SLEEP_VERY_STRESSFUL_DAY,
         * STRESS_NEG_FAIR_OR_POOR_SLEEP_STRESSFUL_DAY_POOR_HISTORY,
         * STRESS_NEG_FAIR_OR_POOR_SLEEP_STRESSFUL_DAY_INACTIVE,
         * STRESS_NEG_GOOD_OR_WORSE_SLEEP_STRESSFUL_DAY,
         * STRESS_NEG_GOOD_OR_FAIR_SLEEP_STRESSFUL_EVENING,
         * STRESS_NEG_POOR_SLEEP_STRESSFUL_EVENING, INVALID.
         *
         * @var string|null
         */
        public ?string $sleepScorePersonalizedInsight = null,
        /**
         * @var array<string, SleepScoreItem>|null
         */
        public ?array $sleepScores = null,
        /**
         * Free-form note entered by the user for this sleep.
         *
         * @var string|null
         */
        public ?string $userNote = null,
        /**
         * Free-form note entered by a parent/guardian for a child's sleep.
         *
         * @var string|null
         */
        public ?string $kidSleepNote = null,
        /**
         * @var int|null
         */
        public ?int $sleepVersion = null,
        /**
         * Sleep need information for the current night.
         *
         * @var SleepNeed|null
         */
        public ?SleepNeed $sleepNeed = null,
        /**
         * Sleep need information for the upcoming night.
         *
         * @var SleepNeed|null
         */
        public ?SleepNeed $nextSleepNeed = null,
        /**
         * List of naps recorded on this calendar date.
         *
         * @var list<DailyNap>|null
         */
        public ?array $dailyNapDTOS = null,
        /**
         * Severity of breathing disruptions detected during sleep: NONE, LOW,
         * MEDIUM, HIGH, or UNMEASURABLE.
         *
         * @var string|null
         */
        public ?string $breathingDisruptionSeverity = null,
        /**
         * Sleep alignment (optimal sleep window) information for this sleep.
         *
         * @var SleepAlignment|null
         */
        public ?SleepAlignment $sleepAlignment = null,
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
            id: Hydrator::int($data, 'id'),
            userProfilePK: Hydrator::int($data, 'userProfilePK'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            sleepTimeSeconds: Hydrator::int($data, 'sleepTimeSeconds'),
            napTimeSeconds: Hydrator::int($data, 'napTimeSeconds'),
            sleepWindowConfirmed: Hydrator::bool($data, 'sleepWindowConfirmed'),
            sleepWindowConfirmationType: Hydrator::string($data, 'sleepWindowConfirmationType'),
            sleepStartTimestampGMT: Hydrator::int($data, 'sleepStartTimestampGMT'),
            sleepEndTimestampGMT: Hydrator::int($data, 'sleepEndTimestampGMT'),
            sleepStartTimestampLocal: Hydrator::int($data, 'sleepStartTimestampLocal'),
            sleepEndTimestampLocal: Hydrator::int($data, 'sleepEndTimestampLocal'),
            autoSleepStartTimestampGMT: Hydrator::int($data, 'autoSleepStartTimestampGMT'),
            autoSleepEndTimestampGMT: Hydrator::int($data, 'autoSleepEndTimestampGMT'),
            sleepQualityTypePK: Hydrator::string($data, 'sleepQualityTypePK'),
            sleepResultTypePK: Hydrator::string($data, 'sleepResultTypePK'),
            unmeasurableSleepSeconds: Hydrator::int($data, 'unmeasurableSleepSeconds'),
            deepSleepSeconds: Hydrator::int($data, 'deepSleepSeconds'),
            lightSleepSeconds: Hydrator::int($data, 'lightSleepSeconds'),
            remSleepSeconds: Hydrator::int($data, 'remSleepSeconds'),
            awakeSleepSeconds: Hydrator::int($data, 'awakeSleepSeconds'),
            deviceRemCapable: Hydrator::bool($data, 'deviceRemCapable'),
            sleepFromDevice: Hydrator::bool($data, 'sleepFromDevice'),
            averageSpO2Value: Hydrator::float($data, 'averageSpO2Value'),
            lowestSpO2Value: Hydrator::int($data, 'lowestSpO2Value'),
            highestSpO2Value: Hydrator::int($data, 'highestSpO2Value'),
            numberOfEventsBelowThreshold: Hydrator::int($data, 'numberOfEventsBelowThreshold'),
            averageSpO2HRSleep: Hydrator::float($data, 'averageSpO2HRSleep'),
            spo2Threshold: Hydrator::int($data, 'spo2Threshold'),
            averageRespirationValue: Hydrator::float($data, 'averageRespirationValue'),
            lowestRespirationValue: Hydrator::float($data, 'lowestRespirationValue'),
            highestRespirationValue: Hydrator::float($data, 'highestRespirationValue'),
            awakeCount: Hydrator::int($data, 'awakeCount'),
            avgSleepStress: Hydrator::float($data, 'avgSleepStress'),
            ageGroup: Hydrator::string($data, 'ageGroup'),
            avgHeartRate: Hydrator::float($data, 'avgHeartRate'),
            sleepScoreFeedback: Hydrator::string($data, 'sleepScoreFeedback'),
            sleepScoreInsight: Hydrator::string($data, 'sleepScoreInsight'),
            sleepScorePersonalizedInsight: Hydrator::string($data, 'sleepScorePersonalizedInsight'),
            sleepScores: Hydrator::map($data, 'sleepScores', SleepScoreItem::fromArray(...)),
            userNote: Hydrator::string($data, 'userNote'),
            kidSleepNote: Hydrator::string($data, 'kidSleepNote'),
            sleepVersion: Hydrator::int($data, 'sleepVersion'),
            sleepNeed: Hydrator::object($data, 'sleepNeed', SleepNeed::fromArray(...)),
            nextSleepNeed: Hydrator::object($data, 'nextSleepNeed', SleepNeed::fromArray(...)),
            dailyNapDTOS: Hydrator::list($data, 'dailyNapDTOS', DailyNap::fromArray(...)),
            breathingDisruptionSeverity: Hydrator::string($data, 'breathingDisruptionSeverity'),
            sleepAlignment: Hydrator::object($data, 'sleepAlignment', SleepAlignment::fromArray(...)),
        );
    }
}
