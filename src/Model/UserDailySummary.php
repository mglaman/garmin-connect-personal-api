<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserDailySummaryDto schema.
 *
 * Generated from the UserDailySummaryDto schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserDailySummary
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfileId = null,
        /**
         * @var string|null
         */
        public ?string $displayName = null,
        /**
         * Total calories burned for the day, including basal metabolic rate
         * (BMR) and active calories.
         *
         * @var float|null
         */
        public ?float $totalKilocalories = null,
        /**
         * Active calories burned while moving throughout the day.
         *
         * @var float|null
         */
        public ?float $activeKilocalories = null,
        /**
         * Basal metabolic rate (BMR) calories burned for the day.
         *
         * @var float|null
         */
        public ?float $bmrKilocalories = null,
        /**
         * Calories consumed for the day.
         *
         * @var float|null
         */
        public ?float $consumedKilocalories = null,
        /**
         * Remaining calories for the day. This is calculated as the user's
         * daily calorie goal minus the calories consumed.
         *
         * @var float|null
         */
        public ?float $remainingKilocalories = null,
        /**
         * Total steps taken for the day.
         *
         * @var int|null
         */
        public ?int $totalSteps = null,
        /**
         * The user's net calorie goal for the day.
         *
         * @var int|null
         */
        public ?int $netCalorieGoal = null,
        /**
         * Total distance traveled for the day, in meters, including both steps
         * and activity distance.
         *
         * @var int|null
         */
        public ?int $totalDistanceMeters = null,
        /**
         * Total steps distance traveled for the day, in meters.
         *
         * @var int|null
         */
        public ?int $wellnessDistanceMeters = null,
        /**
         * @var int|null
         */
        public ?int $userDailySummaryId = null,
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * @var string|null
         */
        public ?string $uuid = null,
        /**
         * User's daily step goal.
         *
         * @var int|null
         */
        public ?int $dailyStepGoal = null,
        /**
         * User's daily pushes goal.
         *
         * @var int|null
         */
        public ?int $dailyPushesGoal = null,
        /**
         * Total distance traveled for the day through wheelchair pushes, in
         * meters.
         *
         * @var int|null
         */
        public ?int $totalPushDistance = null,
        /**
         * Total wheelchair pushes for the day.
         *
         * @var int|null
         */
        public ?int $totalPushes = null,
        /**
         * GMT timestamp of the first wellness data for the day.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $wellnessStartTimeGmt = null,
        /**
         * Local timestamp of the first wellness data for the day.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $wellnessStartTimeLocal = null,
        /**
         * GMT timestamp of the last wellness data for the day.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $wellnessEndTimeGmt = null,
        /**
         * Local timestamp of the last wellness data for the day.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $wellnessEndTimeLocal = null,
        /**
         * Total duration of wellness data for the day, in milliseconds.
         *
         * @var int|null
         */
        public ?int $durationInMilliseconds = null,
        /**
         * @var string|null
         */
        public ?string $wellnessDescription = null,
        /**
         * Total seconds spent while highly active
         *
         * @var int|null
         */
        public ?int $highlyActiveSeconds = null,
        /**
         * Total seconds spent while active
         *
         * @var int|null
         */
        public ?int $activeSeconds = null,
        /**
         * Total seconds spent while sedentary
         *
         * @var int|null
         */
        public ?int $sedentarySeconds = null,
        /**
         * Total seconds spent while sleeping
         *
         * @var int|null
         */
        public ?int $sleepingSeconds = null,
        /**
         * Indicates if wellness was uploaded for the day.
         *
         * @var bool|null
         */
        public ?bool $includesWellnessData = null,
        /**
         * Indicates if activity was uploaded for the day.
         *
         * @var bool|null
         */
        public ?bool $includesActivityData = null,
        /**
         * Indicates if calorie consumed data was provided for the day.
         *
         * @var bool|null
         */
        public ?bool $includesCalorieConsumedData = null,
        /**
         * Total number of moderate intensity minutes for the day.
         *
         * @var int|null
         */
        public ?int $moderateIntensityMinutes = null,
        /**
         * Total number of vigorous intensity minutes for the day.
         *
         * @var int|null
         */
        public ?int $vigorousIntensityMinutes = null,
        /**
         * Total floors distance ascended in meters for the day.
         *
         * @var float|null
         */
        public ?float $floorsAscendedInMeters = null,
        /**
         * Total floors distance descended in meters for the day.
         *
         * @var float|null
         */
        public ?float $floorsDescendedInMeters = null,
        /**
         * Total number of floors ascended for the day.
         *
         * @var float|null
         */
        public ?float $floorsAscended = null,
        /**
         * Total number of floors descended for the day.
         *
         * @var float|null
         */
        public ?float $floorsDescended = null,
        /**
         * User's weekly intensity minutes goal.
         *
         * @var int|null
         */
        public ?int $intensityMinutesGoal = null,
        /**
         * User's daily floors ascended goal.
         *
         * @var int|null
         */
        public ?int $userFloorsAscendedGoal = null,
        /**
         * Minimum heart rate for the day.
         *
         * @var int|null
         */
        public ?int $minHeartRate = null,
        /**
         * Maximum heart rate for the day.
         *
         * @var int|null
         */
        public ?int $maxHeartRate = null,
        /**
         * Resting heart rate for the day.
         *
         * @var int|null
         */
        public ?int $restingHeartRate = null,
        /**
         * Average resting heart rate for the last seven days.
         *
         * @var int|null
         */
        public ?int $lastSevenDaysAvgRestingHeartRate = null,
        /**
         * One of: GARMIN, FITBIT.
         *
         * @var string|null
         */
        public ?string $source = null,
        /**
         * Average stress level for the day.
         *
         * @var int|null
         */
        public ?int $averageStressLevel = null,
        /**
         * Maximum stress level for the day.
         *
         * @var int|null
         */
        public ?int $maxStressLevel = null,
        /**
         * Total duration stress (low, medium, or high) for the day, in
         * seconds.
         *
         * @var int|null
         */
        public ?int $stressDuration = null,
        /**
         * Total duration of 'rest' stress data, in seconds.
         *
         * @var int|null
         */
        public ?int $restStressDuration = null,
        /**
         * Total duration of 'activity' stress data, in seconds.
         *
         * @var int|null
         */
        public ?int $activityStressDuration = null,
        /**
         * Total duration of 'uncategorized' stress data, in seconds.
         *
         * @var int|null
         */
        public ?int $uncategorizedStressDuration = null,
        /**
         * Total duration of stress data from across all categories, in
         * seconds.
         *
         * @var int|null
         */
        public ?int $totalStressDuration = null,
        /**
         * Total duration of 'low' stress data, in seconds.
         *
         * @var int|null
         */
        public ?int $lowStressDuration = null,
        /**
         * Total duration of 'medium' stress data, in seconds.
         *
         * @var int|null
         */
        public ?int $mediumStressDuration = null,
        /**
         * Total duration of 'high' stress data, in seconds.
         *
         * @var int|null
         */
        public ?int $highStressDuration = null,
        /**
         * Percentage of the day spent in stress (low, medium, or high).
         *
         * @var float|null
         */
        public ?float $stressPercentage = null,
        /**
         * Percentage of the day spent in 'rest' stress.
         *
         * @var float|null
         */
        public ?float $restStressPercentage = null,
        /**
         * Percentage of the day spent in 'activity' stress.
         *
         * @var float|null
         */
        public ?float $activityStressPercentage = null,
        /**
         * Percentage of the day spent in 'uncategorized' stress.
         *
         * @var float|null
         */
        public ?float $uncategorizedStressPercentage = null,
        /**
         * Percentage of the day spent in 'low' stress.
         *
         * @var float|null
         */
        public ?float $lowStressPercentage = null,
        /**
         * Percentage of the day spent in 'medium' stress.
         *
         * @var float|null
         */
        public ?float $mediumStressPercentage = null,
        /**
         * Percentage of the day spent in 'high' stress.
         *
         * @var float|null
         */
        public ?float $highStressPercentage = null,
        /**
         * One of: CALM, BALANCED, STRESSFUL, VERY_STRESSFUL, CALM_AWAKE,
         * BALANCED_AWAKE, STRESSFUL_AWAKE, VERY_STRESSFUL_AWAKE, UNKNOWN.
         *
         * @var string|null
         */
        public ?string $stressQualifier = null,
        /**
         * Measured awake time, in seconds.
         *
         * @var int|null
         */
        public ?int $measurableAwakeDuration = null,
        /**
         * Measured asleep time, in seconds.
         *
         * @var int|null
         */
        public ?int $measurableAsleepDuration = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $lastSyncTimestampGMT = null,
        /**
         * Minimum average heart rate for the day, measured over a 2-minute
         * period.
         *
         * @var int|null
         */
        public ?int $minAvgHeartRate = null,
        /**
         * Maximum average heart rate for the day, measured over a 2-minute
         * period.
         *
         * @var int|null
         */
        public ?int $maxAvgHeartRate = null,
        /**
         * Body Battery charged value for the day.
         *
         * @var int|null
         */
        public ?int $bodyBatteryChargedValue = null,
        /**
         * Body Battery drained value for the day.
         *
         * @var int|null
         */
        public ?int $bodyBatteryDrainedValue = null,
        /**
         * Body Battery highest value for the day.
         *
         * @var int|null
         */
        public ?int $bodyBatteryHighestValue = null,
        /**
         * Body Battery lowest value for the day.
         *
         * @var int|null
         */
        public ?int $bodyBatteryLowestValue = null,
        /**
         * Body Battery most recent value.
         *
         * @var int|null
         */
        public ?int $bodyBatteryMostRecentValue = null,
        /**
         * Body Battery charged value during sleep.
         *
         * @var int|null
         */
        public ?int $bodyBatteryDuringSleep = null,
        /**
         * Body Battery value at wake time.
         *
         * @var int|null
         */
        public ?int $bodyBatteryAtWakeTime = null,
        /**
         * Body Battery version.
         *
         * @var float|null
         */
        public ?float $bodyBatteryVersion = null,
        /**
         * Count of abnormal heart rate alerts for the day.
         *
         * @var int|null
         */
        public ?int $abnormalHeartRateAlertsCount = null,
        /**
         * Average Pulse Ox value for the day.
         *
         * @var float|null
         */
        public ?float $averageSpo2 = null,
        /**
         * Lowest Pulse Ox value for the day.
         *
         * @var int|null
         */
        public ?int $lowestSpo2 = null,
        /**
         * Latest Pulse Ox value for the day.
         *
         * @var int|null
         */
        public ?int $latestSpo2 = null,
        /**
         * GMT timestamp of the latest Pulse Ox reading for the day.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $latestSpo2ReadingTimeGmt = null,
        /**
         * Local timestamp of the latest Pulse Ox reading for the day.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $latestSpo2ReadingTimeLocal = null,
        /**
         * Average Pulse Ox Acclimation for the day.
         *
         * @var float|null
         */
        public ?float $averageMonitoringEnvironmentAltitude = null,
        /**
         * Most recent Body Battery dynamic feedback event.
         *
         * @var BodyBatteryDynamicFeedbackEvent|null
         */
        public ?BodyBatteryDynamicFeedbackEvent $bodyBatteryDynamicFeedbackEvent = null,
        /**
         * End of day Body Battery dynamic feedback event.
         *
         * @var BodyBatteryDynamicFeedbackEvent|null
         */
        public ?BodyBatteryDynamicFeedbackEvent $endOfDayBodyBatteryDynamicFeedbackEvent = null,
        /**
         * List of Body Battery factors for the day.
         *
         * @var list<BodyBatteryActivityEvent>|null
         */
        public ?array $bodyBatteryActivityEventList = null,
        /**
         * Indicates if the user is experiencing jet lag on this day.
         *
         * @var bool|null
         */
        public ?bool $isJetLagDay = null,
        /**
         * Name of the trip associated with jet lag, if applicable.
         *
         * @var string|null
         */
        public ?string $jetLagTripName = null,
        /**
         * The amount of hydration consumed for the day, in milliliters.
         *
         * @var float|null
         */
        public ?float $hydrationValueInML = null,
        /**
         * The user's hydration goal for the day, in milliliters.
         *
         * @var float|null
         */
        public ?float $hydrationGoalInML = null,
        /**
         * Average respiration value while awake.
         *
         * @var float|null
         */
        public ?float $avgWakingRespirationValue = null,
        /**
         * Highest respiration value for the day.
         *
         * @var float|null
         */
        public ?float $highestRespirationValue = null,
        /**
         * Lowest respiration value for the day.
         *
         * @var float|null
         */
        public ?float $lowestRespirationValue = null,
        /**
         * Latest respiration value for the day.
         *
         * @var float|null
         */
        public ?float $latestRespirationValue = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $latestRespirationTimeGMT = null,
        /**
         * Version of the respiration algorithm used.
         *
         * @var int|null
         */
        public ?int $respirationAlgorithmVersion = null,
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
            userProfileId: Hydrator::int($data, 'userProfileId'),
            displayName: Hydrator::string($data, 'displayName'),
            totalKilocalories: Hydrator::float($data, 'totalKilocalories'),
            activeKilocalories: Hydrator::float($data, 'activeKilocalories'),
            bmrKilocalories: Hydrator::float($data, 'bmrKilocalories'),
            consumedKilocalories: Hydrator::float($data, 'consumedKilocalories'),
            remainingKilocalories: Hydrator::float($data, 'remainingKilocalories'),
            totalSteps: Hydrator::int($data, 'totalSteps'),
            netCalorieGoal: Hydrator::int($data, 'netCalorieGoal'),
            totalDistanceMeters: Hydrator::int($data, 'totalDistanceMeters'),
            wellnessDistanceMeters: Hydrator::int($data, 'wellnessDistanceMeters'),
            userDailySummaryId: Hydrator::int($data, 'userDailySummaryId'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            uuid: Hydrator::string($data, 'uuid'),
            dailyStepGoal: Hydrator::int($data, 'dailyStepGoal'),
            dailyPushesGoal: Hydrator::int($data, 'dailyPushesGoal'),
            totalPushDistance: Hydrator::int($data, 'totalPushDistance'),
            totalPushes: Hydrator::int($data, 'totalPushes'),
            wellnessStartTimeGmt: Hydrator::string($data, 'wellnessStartTimeGmt'),
            wellnessStartTimeLocal: Hydrator::string($data, 'wellnessStartTimeLocal'),
            wellnessEndTimeGmt: Hydrator::string($data, 'wellnessEndTimeGmt'),
            wellnessEndTimeLocal: Hydrator::string($data, 'wellnessEndTimeLocal'),
            durationInMilliseconds: Hydrator::int($data, 'durationInMilliseconds'),
            wellnessDescription: Hydrator::string($data, 'wellnessDescription'),
            highlyActiveSeconds: Hydrator::int($data, 'highlyActiveSeconds'),
            activeSeconds: Hydrator::int($data, 'activeSeconds'),
            sedentarySeconds: Hydrator::int($data, 'sedentarySeconds'),
            sleepingSeconds: Hydrator::int($data, 'sleepingSeconds'),
            includesWellnessData: Hydrator::bool($data, 'includesWellnessData'),
            includesActivityData: Hydrator::bool($data, 'includesActivityData'),
            includesCalorieConsumedData: Hydrator::bool($data, 'includesCalorieConsumedData'),
            moderateIntensityMinutes: Hydrator::int($data, 'moderateIntensityMinutes'),
            vigorousIntensityMinutes: Hydrator::int($data, 'vigorousIntensityMinutes'),
            floorsAscendedInMeters: Hydrator::float($data, 'floorsAscendedInMeters'),
            floorsDescendedInMeters: Hydrator::float($data, 'floorsDescendedInMeters'),
            floorsAscended: Hydrator::float($data, 'floorsAscended'),
            floorsDescended: Hydrator::float($data, 'floorsDescended'),
            intensityMinutesGoal: Hydrator::int($data, 'intensityMinutesGoal'),
            userFloorsAscendedGoal: Hydrator::int($data, 'userFloorsAscendedGoal'),
            minHeartRate: Hydrator::int($data, 'minHeartRate'),
            maxHeartRate: Hydrator::int($data, 'maxHeartRate'),
            restingHeartRate: Hydrator::int($data, 'restingHeartRate'),
            lastSevenDaysAvgRestingHeartRate: Hydrator::int($data, 'lastSevenDaysAvgRestingHeartRate'),
            source: Hydrator::string($data, 'source'),
            averageStressLevel: Hydrator::int($data, 'averageStressLevel'),
            maxStressLevel: Hydrator::int($data, 'maxStressLevel'),
            stressDuration: Hydrator::int($data, 'stressDuration'),
            restStressDuration: Hydrator::int($data, 'restStressDuration'),
            activityStressDuration: Hydrator::int($data, 'activityStressDuration'),
            uncategorizedStressDuration: Hydrator::int($data, 'uncategorizedStressDuration'),
            totalStressDuration: Hydrator::int($data, 'totalStressDuration'),
            lowStressDuration: Hydrator::int($data, 'lowStressDuration'),
            mediumStressDuration: Hydrator::int($data, 'mediumStressDuration'),
            highStressDuration: Hydrator::int($data, 'highStressDuration'),
            stressPercentage: Hydrator::float($data, 'stressPercentage'),
            restStressPercentage: Hydrator::float($data, 'restStressPercentage'),
            activityStressPercentage: Hydrator::float($data, 'activityStressPercentage'),
            uncategorizedStressPercentage: Hydrator::float($data, 'uncategorizedStressPercentage'),
            lowStressPercentage: Hydrator::float($data, 'lowStressPercentage'),
            mediumStressPercentage: Hydrator::float($data, 'mediumStressPercentage'),
            highStressPercentage: Hydrator::float($data, 'highStressPercentage'),
            stressQualifier: Hydrator::string($data, 'stressQualifier'),
            measurableAwakeDuration: Hydrator::int($data, 'measurableAwakeDuration'),
            measurableAsleepDuration: Hydrator::int($data, 'measurableAsleepDuration'),
            lastSyncTimestampGMT: Hydrator::string($data, 'lastSyncTimestampGMT'),
            minAvgHeartRate: Hydrator::int($data, 'minAvgHeartRate'),
            maxAvgHeartRate: Hydrator::int($data, 'maxAvgHeartRate'),
            bodyBatteryChargedValue: Hydrator::int($data, 'bodyBatteryChargedValue'),
            bodyBatteryDrainedValue: Hydrator::int($data, 'bodyBatteryDrainedValue'),
            bodyBatteryHighestValue: Hydrator::int($data, 'bodyBatteryHighestValue'),
            bodyBatteryLowestValue: Hydrator::int($data, 'bodyBatteryLowestValue'),
            bodyBatteryMostRecentValue: Hydrator::int($data, 'bodyBatteryMostRecentValue'),
            bodyBatteryDuringSleep: Hydrator::int($data, 'bodyBatteryDuringSleep'),
            bodyBatteryAtWakeTime: Hydrator::int($data, 'bodyBatteryAtWakeTime'),
            bodyBatteryVersion: Hydrator::float($data, 'bodyBatteryVersion'),
            abnormalHeartRateAlertsCount: Hydrator::int($data, 'abnormalHeartRateAlertsCount'),
            averageSpo2: Hydrator::float($data, 'averageSpo2'),
            lowestSpo2: Hydrator::int($data, 'lowestSpo2'),
            latestSpo2: Hydrator::int($data, 'latestSpo2'),
            latestSpo2ReadingTimeGmt: Hydrator::string($data, 'latestSpo2ReadingTimeGmt'),
            latestSpo2ReadingTimeLocal: Hydrator::string($data, 'latestSpo2ReadingTimeLocal'),
            averageMonitoringEnvironmentAltitude: Hydrator::float($data, 'averageMonitoringEnvironmentAltitude'),
            bodyBatteryDynamicFeedbackEvent: Hydrator::object($data, 'bodyBatteryDynamicFeedbackEvent', BodyBatteryDynamicFeedbackEvent::fromArray(...)),
            endOfDayBodyBatteryDynamicFeedbackEvent: Hydrator::object($data, 'endOfDayBodyBatteryDynamicFeedbackEvent', BodyBatteryDynamicFeedbackEvent::fromArray(...)),
            bodyBatteryActivityEventList: Hydrator::list($data, 'bodyBatteryActivityEventList', BodyBatteryActivityEvent::fromArray(...)),
            isJetLagDay: Hydrator::bool($data, 'isJetLagDay'),
            jetLagTripName: Hydrator::string($data, 'jetLagTripName'),
            hydrationValueInML: Hydrator::float($data, 'hydrationValueInML'),
            hydrationGoalInML: Hydrator::float($data, 'hydrationGoalInML'),
            avgWakingRespirationValue: Hydrator::float($data, 'avgWakingRespirationValue'),
            highestRespirationValue: Hydrator::float($data, 'highestRespirationValue'),
            lowestRespirationValue: Hydrator::float($data, 'lowestRespirationValue'),
            latestRespirationValue: Hydrator::float($data, 'latestRespirationValue'),
            latestRespirationTimeGMT: Hydrator::string($data, 'latestRespirationTimeGMT'),
            respirationAlgorithmVersion: Hydrator::int($data, 'respirationAlgorithmVersion'),
        );
    }
}
