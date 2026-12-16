<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SummarizedActivityDTO schema.
 *
 * Generated from the SummarizedActivityDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SummarizedActivity
{
    public function __construct(
        /**
         * Unique identifier of the activity
         *
         * @var int|null
         */
        public ?int $activityId = null,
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
         * Activity start date and time in the local time zone, in yyyy-MM-dd
         * HH:mm:ss format without a UTC offset
         *
         * Example: '2026-08-31 17:01:18'.
         *
         * @var string|null
         */
        public ?string $startTimeLocal = null,
        /**
         * Activity start date and time in GMT (UTC), in yyyy-MM-dd HH:mm:ss
         * format without a UTC offset suffix
         *
         * Example: '2026-08-31 22:01:18'.
         *
         * @var string|null
         */
        public ?string $startTimeGMT = null,
        /**
         * Activity type for the activity, such as running, cycling, or
         * swimming
         *
         * @var ActivityType|null
         */
        public ?ActivityType $activityType = null,
        /**
         * Event classification associated with the activity
         *
         * @var EventType|null
         */
        public ?EventType $eventType = null,
        /**
         * Comment associated with an activity, including its text, author
         * details, creation and update timestamps, likes, and the requesting
         * user\u0027s edit and delete permissions"
         *
         * @var list<ActivityComment>|null
         */
        public ?array $comments = null,
        /**
         * Indicates whether the user marked the activity as a favorite.
         *
         * @var bool|null
         */
        public ?bool $isFavorite = null,
        /**
         * Indicates whether the activity is a personal record.
         *
         * @var bool|null
         */
        public ?bool $isPR = null,
        /**
         * Indicates whether calories were automatically calculated for the
         * activity.
         *
         * @var bool|null
         */
        public ?bool $isAutoCalcCalories = null,
        /**
         * Indicates whether the activity is a parent activity.
         *
         * @var bool|null
         */
        public ?bool $isParent = null,
        /**
         * Identifier of the parent activity
         *
         * @var int|null
         */
        public ?int $parentId = null,
        /**
         * The distance for the activity, in meters
         *
         * @var float|null
         */
        public ?float $distance = null,
        /**
         * The duration for the activity, in seconds
         *
         * Example: 2400.931884765625.
         *
         * @var float|null
         */
        public ?float $duration = null,
        /**
         * The elapsed duration for the activity, in seconds
         *
         * Example: 2404.966064453125.
         *
         * @var float|null
         */
        public ?float $elapsedDuration = null,
        /**
         * The moving duration for the activity, in seconds
         *
         * Example: 2396.947021484375.
         *
         * @var float|null
         */
        public ?float $movingDuration = null,
        /**
         * The elevation gain for the activity, in meters
         *
         * @var float|null
         */
        public ?float $elevationGain = null,
        /**
         * The elevation loss for the activity, in meters
         *
         * @var float|null
         */
        public ?float $elevationLoss = null,
        /**
         * The average speed for the activity, in meters per second
         *
         * @var float|null
         */
        public ?float $averageSpeed = null,
        /**
         * The maximum speed for the activity, in meters per second
         *
         * @var float|null
         */
        public ?float $maxSpeed = null,
        /**
         * The start latitude for the activity, in decimal degrees
         *
         * @var float|null
         */
        public ?float $startLatitude = null,
        /**
         * The start longitude for the activity, in decimal degrees
         *
         * @var float|null
         */
        public ?float $startLongitude = null,
        /**
         * Indicates whether the activity has a polyline.
         *
         * @var bool|null
         */
        public ?bool $hasPolyline = null,
        /**
         * Indicates whether the activity has images.
         *
         * @var bool|null
         */
        public ?bool $hasImages = null,
        /**
         * Identifier of the activity owner
         *
         * @var int|null
         */
        public ?int $ownerId = null,
        /**
         * The owner display name associated with the activity
         *
         * @var string|null
         */
        public ?string $ownerDisplayName = null,
        /**
         * The owner full name associated with the activity
         *
         * @var string|null
         */
        public ?string $ownerFullName = null,
        /**
         * The owner profile image url small associated with the activity
         *
         * @var string|null
         */
        public ?string $ownerProfileImageUrlSmall = null,
        /**
         * The owner profile image url medium associated with the activity
         *
         * @var string|null
         */
        public ?string $ownerProfileImageUrlMedium = null,
        /**
         * The owner profile image url large associated with the activity
         *
         * @var string|null
         */
        public ?string $ownerProfileImageUrlLarge = null,
        /**
         * The calories for the activity, in kilocalories
         *
         * @var float|null
         */
        public ?float $calories = null,
        /**
         * The BMR calories for the activity, in kilocalories
         *
         * @var float|null
         */
        public ?float $bmrCalories = null,
        /**
         * The average heart rate for the activity, in beats per minute
         *
         * @var float|null
         */
        public ?float $averageHR = null,
        /**
         * The maximum heart rate for the activity, in beats per minute
         *
         * @var float|null
         */
        public ?float $maxHR = null,
        /**
         * The average running cadence for the activity, in steps per minute
         *
         * @var float|null
         */
        public ?float $averageRunningCadenceInStepsPerMinute = null,
        /**
         * The maximum running cadence for the activity, in steps per minute
         *
         * @var float|null
         */
        public ?float $maxRunningCadenceInStepsPerMinute = null,
        /**
         * The maximum lap average run cadence for the activity, in steps per
         * minute
         *
         * @var float|null
         */
        public ?float $maxLapAvgRunCadence = null,
        /**
         * The average biking cadence in rev per minute for the activity, in
         * revolutions per minute
         *
         * @var float|null
         */
        public ?float $averageBikingCadenceInRevPerMinute = null,
        /**
         * The maximum biking cadence in rev per minute for the activity, in
         * revolutions per minute
         *
         * @var float|null
         */
        public ?float $maxBikingCadenceInRevPerMinute = null,
        /**
         * The average swim cadence in strokes per minute for the activity, in
         * strokes per minute
         *
         * @var float|null
         */
        public ?float $averageSwimCadenceInStrokesPerMinute = null,
        /**
         * The maximum swim cadence in strokes per minute for the activity, in
         * strokes per minute
         *
         * @var float|null
         */
        public ?float $maxSwimCadenceInStrokesPerMinute = null,
        /**
         * The average SWOLF for the activity
         *
         * @var float|null
         */
        public ?float $averageSwolf = null,
        /**
         * Number of active lengths recorded for the activity
         *
         * @var int|null
         */
        public ?int $activeLengths = null,
        /**
         * Total number of steps recorded for the activity
         *
         * @var int|null
         */
        public ?int $steps = null,
        /**
         * Number of likes associated with the activity
         *
         * @var int|null
         */
        public ?int $numberOfActivityLikes = null,
        /**
         * Number of comments associated with the activity
         *
         * @var int|null
         */
        public ?int $numberOfActivityComments = null,
        /**
         * Indicates whether the current user has liked the activity.
         *
         * @var bool|null
         */
        public ?bool $likedByUser = null,
        /**
         * Indicates whether the current user has commented on the activity.
         *
         * @var bool|null
         */
        public ?bool $commentedByUser = null,
        /**
         * List of activity like display names values associated with the
         * activity
         *
         * @var list<string>|null
         */
        public ?array $activityLikeDisplayNames = null,
        /**
         * List of activity like full names values associated with the activity
         *
         * @var list<string>|null
         */
        public ?array $activityLikeFullNames = null,
        /**
         * List of activity like profile image urls values associated with the
         * activity
         *
         * @var list<string>|null
         */
        public ?array $activityLikeProfileImageUrls = null,
        /**
         * The requestor relationship associated with the activity
         *
         * @var string|null
         */
        public ?string $requestorRelationship = null,
        /**
         * Additional AccessControlRule details for the activity
         *
         * @var AccessControlRule|null
         */
        public ?AccessControlRule $privacy = null,
        /**
         * Pool length, in centimeters. The current implementation returns the
         * normalized value without conversion, even when unitOfPoolLength
         * indicates meters or yards.
         *
         * @var float|null
         */
        public ?float $poolLength = null,
        /**
         * Unit used for the pool length value
         *
         * @var Unit|null
         */
        public ?Unit $unitOfPoolLength = null,
        /**
         * Indicates whether the activity has a video.
         *
         * @var bool|null
         */
        public ?bool $hasVideo = null,
        /**
         * The video url associated with the activity
         *
         * @var string|null
         */
        public ?string $videoUrl = null,
        /**
         * Activity start timestamp, in milliseconds since the Unix epoch
         * (1970-01-01T00:00:00Z)
         *
         * Example: 1788213678000.
         *
         * @var int|null
         */
        public ?int $beginTimestamp = null,
        /**
         * Identifier of the sport type
         *
         * @var int|null
         */
        public ?int $sportTypeId = null,
        /**
         * The average power for the activity, in watts
         *
         * @var float|null
         */
        public ?float $avgPower = null,
        /**
         * The maximum power for the activity, in watts
         *
         * @var float|null
         */
        public ?float $maxPower = null,
        /**
         * The aerobic training effect for the activity
         *
         * @var float|null
         */
        public ?float $aerobicTrainingEffect = null,
        /**
         * The anaerobic training effect for the activity
         *
         * @var float|null
         */
        public ?float $anaerobicTrainingEffect = null,
        /**
         * Total number of strokes recorded for the activity
         *
         * @var float|null
         */
        public ?float $strokes = null,
        /**
         * The norm power for the activity, in watts
         *
         * @var float|null
         */
        public ?float $normPower = null,
        /**
         * The left balance for the activity
         *
         * @var float|null
         */
        public ?float $leftBalance = null,
        /**
         * The right balance for the activity
         *
         * @var float|null
         */
        public ?float $rightBalance = null,
        /**
         * The average left balance for the activity
         *
         * @var float|null
         */
        public ?float $avgLeftBalance = null,
        /**
         * Maximum average power over a 20-minute interval for the activity, in
         * watts
         *
         * @var float|null
         */
        public ?float $max20MinPower = null,
        /**
         * The average vertical oscillation for the activity, in centimeters
         *
         * @var float|null
         */
        public ?float $avgVerticalOscillation = null,
        /**
         * The average ground contact time for the activity, in milliseconds
         *
         * @var float|null
         */
        public ?float $avgGroundContactTime = null,
        /**
         * Average stride length for the activity, in centimeters
         *
         * @var float|null
         */
        public ?float $avgStrideLength = null,
        /**
         * The average fractional cadence for the activity, in steps per minute
         *
         * @var float|null
         */
        public ?float $avgFractionalCadence = null,
        /**
         * The maximum fractional cadence for the activity, in steps per minute
         *
         * @var float|null
         */
        public ?float $maxFractionalCadence = null,
        /**
         * The training stress score for the activity
         *
         * @var float|null
         */
        public ?float $trainingStressScore = null,
        /**
         * The intensity factor for the activity, expressed as a percentage in
         * decimal form (for example, 0.80 represents 80%)
         *
         * @var float|null
         */
        public ?float $intensityFactor = null,
        /**
         * The vo2max value for the activity
         *
         * @var float|null
         */
        public ?float $vO2MaxValue = null,
        /**
         * The average vertical ratio for the activity
         *
         * @var float|null
         */
        public ?float $avgVerticalRatio = null,
        /**
         * The average ground contact balance for the activity
         *
         * @var float|null
         */
        public ?float $avgGroundContactBalance = null,
        /**
         * Lactate-threshold heart rate for the activity, in beats per minute
         *
         * @var float|null
         */
        public ?float $lactateThresholdBpm = null,
        /**
         * The lactate threshold speed for the activity, in centimeters per
         * millisecond
         *
         * @var float|null
         */
        public ?float $getlactateThresholdSpeed = null,
        /**
         * The maximum FTP for the activity, in watts
         *
         * @var float|null
         */
        public ?float $maxFtp = null,
        /**
         * The average stroke distance for the activity, in centimeters
         *
         * @var float|null
         */
        public ?float $avgStrokeDistance = null,
        /**
         * The average stroke cadence for the activity, in strokes per minute
         *
         * @var float|null
         */
        public ?float $avgStrokeCadence = null,
        /**
         * The maximum stroke cadence for the activity, in strokes per minute
         *
         * @var float|null
         */
        public ?float $maxStrokeCadence = null,
        /**
         * Average number of strokes per active length for the activity
         *
         * @var float|null
         */
        public ?float $avgStrokes = null,
        /**
         * Minimum number of strokes recorded for a length in the activity
         *
         * @var float|null
         */
        public ?float $minStrokes = null,
        /**
         * The minimum temperature for the activity, in degrees Celsius
         *
         * @var float|null
         */
        public ?float $minTemperature = null,
        /**
         * The maximum temperature for the activity, in degrees Celsius
         *
         * @var float|null
         */
        public ?float $maxTemperature = null,
        /**
         * The minimum elevation for the activity, in meters
         *
         * @var float|null
         */
        public ?float $minElevation = null,
        /**
         * The maximum elevation for the activity, in meters
         *
         * @var float|null
         */
        public ?float $maxElevation = null,
        /**
         * The average elevation of the activity in meters
         *
         * @var float|null
         */
        public ?float $avgElevation = null,
        /**
         * The average double cadence for the activity, in steps per minute
         *
         * @var float|null
         */
        public ?float $avgDoubleCadence = null,
        /**
         * The maximum double cadence for the activity, in steps per minute
         *
         * @var float|null
         */
        public ?float $maxDoubleCadence = null,
        /**
         * Indicates whether elevation data for the activity has been
         * corrected.
         *
         * @var bool|null
         */
        public ?bool $isElevationCorrected = null,
        /**
         * List of SummarizedExerciseSet values associated with the activity
         *
         * @var list<SummarizedExerciseSet>|null
         */
        public ?array $summarizedExerciseSets = null,
        /**
         * The maximum depth for the activity, in centimeters
         *
         * @var float|null
         */
        public ?float $maxDepth = null,
        /**
         * The average depth for the activity, in centimeters
         *
         * @var float|null
         */
        public ?float $avgDepth = null,
        /**
         * The surface interval for the activity, in milliseconds
         *
         * @var float|null
         */
        public ?float $surfaceInterval = null,
        /**
         * The start N2 for the activity
         *
         * @var float|null
         */
        public ?float $startN2 = null,
        /**
         * The end N2 for the activity
         *
         * @var float|null
         */
        public ?float $endN2 = null,
        /**
         * The start CNS for the activity
         *
         * @var float|null
         */
        public ?float $startCns = null,
        /**
         * The end CNS for the activity
         *
         * @var float|null
         */
        public ?float $endCns = null,
        /**
         * Indicates whether the dive was a decompression dive.
         *
         * @var bool|null
         */
        public ?bool $isDecoDive = null,
        /**
         * Additional SummarizedDiveInfo details for the activity
         *
         * @var SummarizedDiveInfo|null
         */
        public ?SummarizedDiveInfo $summarizedDiveInfo = null,
        /**
         * Number of dives recorded in the activity
         *
         * @var int|null
         */
        public ?int $diveCount = null,
        /**
         * List of UserInfoDto values associated with the activity
         *
         * @var list<UserInfo>|null
         */
        public ?array $activityLikeAuthors = null,
        /**
         * The average vertical speed for the activity, in meters per second
         *
         * @var float|null
         */
        public ?float $avgVerticalSpeed = null,
        /**
         * The maximum vertical speed for the activity, in meters per second
         *
         * @var float|null
         */
        public ?float $maxVerticalSpeed = null,
        /**
         * Number of floors climbed during the activity
         *
         * @var float|null
         */
        public ?float $floorsClimbed = null,
        /**
         * Number of floors descended during the activity
         *
         * @var float|null
         */
        public ?float $floorsDescended = null,
        /**
         * The manufacturer associated with the activity
         *
         * @var string|null
         */
        public ?string $manufacturer = null,
        /**
         * Sequential dive number for the activity
         *
         * @var int|null
         */
        public ?int $diveNumber = null,
        /**
         * Location name associated with the activity
         *
         * @var string|null
         */
        public ?string $locationName = null,
        /**
         * The bottom time for the activity, in seconds
         *
         * @var float|null
         */
        public ?float $bottomTime = null,
        /**
         * Number of laps recorded for the activity
         *
         * @var int|null
         */
        public ?int $lapCount = null,
        /**
         * The end latitude for the activity, in decimal degrees
         *
         * @var float|null
         */
        public ?float $endLatitude = null,
        /**
         * The end longitude for the activity, in decimal degrees
         *
         * @var float|null
         */
        public ?float $endLongitude = null,
        /**
         * The flow for the activity
         *
         * @var float|null
         */
        public ?float $flow = null,
        /**
         * The grit for the activity
         *
         * @var float|null
         */
        public ?float $grit = null,
        /**
         * Number of jumps recorded for the activity
         *
         * @var int|null
         */
        public ?int $jumpCount = null,
        /**
         * The energy expenditure estimated for the activity, in kilojoules
         *
         * @var float|null
         */
        public ?float $caloriesEstimated = null,
        /**
         * The energy consumed for the activity, in kilojoules
         *
         * @var float|null
         */
        public ?float $caloriesConsumed = null,
        /**
         * The water estimated for the activity, in milliliters
         *
         * @var float|null
         */
        public ?float $waterEstimated = null,
        /**
         * The water consumed for the activity, in milliliters
         *
         * @var float|null
         */
        public ?float $waterConsumed = null,
        /**
         * Maximum average power over a 1-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_1 = null,
        /**
         * Maximum average power over a 2-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_2 = null,
        /**
         * Maximum average power over a 5-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_5 = null,
        /**
         * Maximum average power over a 10-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_10 = null,
        /**
         * Maximum average power over a 20-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_20 = null,
        /**
         * Maximum average power over a 30-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_30 = null,
        /**
         * Maximum average power over a 60-second interval for the activity, in
         * watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_60 = null,
        /**
         * Maximum average power over a 120-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_120 = null,
        /**
         * Maximum average power over a 300-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_300 = null,
        /**
         * Maximum average power over a 600-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_600 = null,
        /**
         * Maximum average power over a 1200-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_1200 = null,
        /**
         * Maximum average power over a 1800-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_1800 = null,
        /**
         * Maximum average power over a 3600-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_3600 = null,
        /**
         * Maximum average power over a 7200-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_7200 = null,
        /**
         * Maximum average power over a 18000-second interval for the activity,
         * in watts
         *
         * @var int|null
         */
        public ?int $maxAvgPower_18000 = null,
        /**
         * Indicates whether the activity is excluded from power curve reports.
         *
         * @var bool|null
         */
        public ?bool $excludeFromPowerCurveReports = null,
        /**
         * Total number of exercise sets recorded for the activity
         *
         * @var int|null
         */
        public ?int $totalSets = null,
        /**
         * Number of active exercise sets recorded for the activity
         *
         * @var int|null
         */
        public ?int $activeSets = null,
        /**
         * Total number of repetitions recorded for the activity
         *
         * @var int|null
         */
        public ?int $totalReps = null,
        /**
         * The minimum respiration rate for the activity, in breaths per minute
         *
         * @var float|null
         */
        public ?float $minRespirationRate = null,
        /**
         * The maximum respiration rate for the activity, in breaths per minute
         *
         * @var float|null
         */
        public ?float $maxRespirationRate = null,
        /**
         * The average respiration rate for the activity, in breaths per minute
         *
         * @var float|null
         */
        public ?float $avgRespirationRate = null,
        /**
         * Training-effect label for the activity
         *
         * @var string|null
         */
        public ?string $trainingEffectLabel = null,
        /**
         * The activity training load for the activity
         *
         * @var float|null
         */
        public ?float $activityTrainingLoad = null,
        /**
         * The average flow for the activity
         *
         * @var float|null
         */
        public ?float $avgFlow = null,
        /**
         * The average grit for the activity
         *
         * @var float|null
         */
        public ?float $avgGrit = null,
        /**
         * The minimum activity lap duration for the activity, in seconds
         *
         * Example: 1199.947021484375.
         *
         * @var float|null
         */
        public ?float $minActivityLapDuration = null,
        /**
         * The average stress for the activity
         *
         * @var float|null
         */
        public ?float $avgStress = null,
        /**
         * The start stress for the activity
         *
         * @var float|null
         */
        public ?float $startStress = null,
        /**
         * The end stress for the activity
         *
         * @var float|null
         */
        public ?float $endStress = null,
        /**
         * The difference stress for the activity
         *
         * @var float|null
         */
        public ?float $differenceStress = null,
        /**
         * The maximum stress for the activity
         *
         * @var float|null
         */
        public ?float $maxStress = null,
        /**
         * Aerobic training-effect classification for the activity
         *
         * @var string|null
         */
        public ?string $aerobicTrainingEffectMessage = null,
        /**
         * Anaerobic training-effect classification for the activity
         *
         * @var string|null
         */
        public ?string $anaerobicTrainingEffectMessage = null,
        /**
         * Summary measurements for the activity splits
         *
         * @var list<MinimalSplitSummary>|null
         */
        public ?array $splitSummaries = null,
        /**
         * Indicates whether the activity was recorded manually.
         *
         * @var bool|null
         */
        public ?bool $isManualActivity = null,
        /**
         * The moderate intensity duration for the activity, in minutes
         *
         * @var int|null
         */
        public ?int $moderateIntensityMinutes = null,
        /**
         * The vigorous intensity duration for the activity, in minutes
         *
         * @var int|null
         */
        public ?int $vigorousIntensityMinutes = null,
        /**
         * The maximum bottom time for the activity, in seconds
         *
         * @var float|null
         */
        public ?float $maxBottomTime = null,
        /**
         * Indicates whether the activity has a Seed Firstbeat profile.
         *
         * @var bool|null
         */
        public ?bool $hasSeedFirstbeatProfile = null,
        /**
         * The average grade adjusted speed for the activity, in meters per
         * second
         *
         * @var float|null
         */
        public ?float $avgGradeAdjustedSpeed = null,
        /**
         * The average wheelchair cadence for the activity, in strokes per
         * minute
         *
         * @var float|null
         */
        public ?float $avgWheelchairCadence = null,
        /**
         * The maximum wheelchair cadence for the activity, in strokes per
         * minute
         *
         * @var float|null
         */
        public ?float $maxWheelchairCadence = null,
        /**
         * The average jump rope cadence for the activity, in repetitions per
         * minute
         *
         * @var float|null
         */
        public ?float $avgJumpRopeCadence = null,
        /**
         * The maximum jump rope cadence for the activity, in repetitions per
         * minute
         *
         * @var float|null
         */
        public ?float $maxJumpRopeCadence = null,
        /**
         * The name of the game being played
         *
         * @var string|null
         */
        public ?string $gameName = null,
        /**
         * The difference body battery for the activity
         *
         * @var int|null
         */
        public ?int $differenceBodyBattery = null,
        /**
         * The type of game the activity was recorded
         *
         * One of: GENERIC_WIN_LOSS_RESULT, GENERIC_PLACEMENT_RESULT, SANDBOX,
         * MATCH_PLAY, BATTLE_ROYALE.
         *
         * @var string|null
         */
        public ?string $gameType = null,
        /**
         * Pack weight carried by the user at the start of the activity, in
         * grams
         *
         * @var float|null
         */
        public ?float $beginPackWeight = null,
        /**
         * the time, in seconds, for the fastest 1000 meter split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_1000 = null,
        /**
         * the time, in seconds, for the fastest mile split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_1609 = null,
        /**
         * the time, in seconds, for the fastest 5k meter split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_5000 = null,
        /**
         * the time, in seconds, for the fastest 10k meter split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_10000 = null,
        /**
         * the time, in seconds, for the fastest half marathon split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_21098 = null,
        /**
         * the time, in seconds, for the fastest marathon split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_42195 = null,
        /**
         * the time, in seconds, for the fastest 40k split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_40000 = null,
        /**
         * the time, in seconds, for the fastest 100 meter split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_100 = null,
        /**
         * the time, in seconds, for the fastest 400 meter split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_400 = null,
        /**
         * the time, in seconds, for the fastest 750 meter split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_750 = null,
        /**
         * the time, in seconds, for the fastest 1500 meter split in the
         * activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_1500 = null,
        /**
         * the time, in seconds, for the fastest 100 yard (actually 91.44
         * meter) split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_91 = null,
        /**
         * the time, in seconds, for the fastest 500 yard (actually 457.2
         * meter) split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_457 = null,
        /**
         * the time, in seconds, for the fastest 1000 yard (actually 914.4
         * meter) split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_914 = null,
        /**
         * the time, in seconds, for the fastest 1650 yard (actually 1508.76
         * meter) split in the activity
         *
         * @var float|null
         */
        public ?float $fastestSplit_1508 = null,
        /**
         * Impact on the body post activity(equivalent distance in meters)
         *
         * @var float|null
         */
        public ?float $impactLoad = null,
        /**
         * Step Speed Loss metric for a running activity, expressed as a
         * distance in centimeters
         *
         * @var float|null
         */
        public ?float $avgStepSpeedLoss = null,
        /**
         * Step Speed Loss Percentage metric for a running activity, expressed
         * as a percentage
         *
         * @var float|null
         */
        public ?float $avgStepSpeedLossPercent = null,
        /**
         * The number of seconds that the user's heart rate was in zone 1
         *
         * Example: 6.001.
         *
         * @var float|null
         */
        public ?float $hrTimeInZone_1 = null,
        /**
         * The number of seconds that the user's heart rate was in zone 2
         *
         * Example: 30.
         *
         * @var float|null
         */
        public ?float $hrTimeInZone_2 = null,
        /**
         * The number of seconds that the user's heart rate was in zone 3
         *
         * Example: 793.001.
         *
         * @var float|null
         */
        public ?float $hrTimeInZone_3 = null,
        /**
         * The number of seconds that the user's heart rate was in zone 4
         *
         * Example: 1120.344.
         *
         * @var float|null
         */
        public ?float $hrTimeInZone_4 = null,
        /**
         * The number of seconds that the user's heart rate was in zone 5
         *
         * Example: 446.603.
         *
         * @var float|null
         */
        public ?float $hrTimeInZone_5 = null,
        /**
         * The number of seconds that the user's power was in zone 1
         *
         * Example: 351.933.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_1 = null,
        /**
         * The number of seconds that the user's power was in zone 2
         *
         * Example: 1300.59.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_2 = null,
        /**
         * The number of seconds that the user's power was in zone 3
         *
         * Example: 409.005.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_3 = null,
        /**
         * The number of seconds that the user's power was in zone 4
         *
         * Example: 224.005.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_4 = null,
        /**
         * The number of seconds that the user's power was in zone 5
         *
         * Example: 79.999.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_5 = null,
        /**
         * The number of seconds that the user's power was in zone 6
         *
         * Example: 26.005.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_6 = null,
        /**
         * The number of seconds that the user's power was in zone 7
         *
         * Example: 8.999.
         *
         * @var float|null
         */
        public ?float $powerTimeInZone_7 = null,
        /**
         * The duration of the longest pool apnea interval, in seconds
         *
         * @var float|null
         */
        public ?float $longestPoolApneaInterval = null,
        /**
         * Average force applied in the cycling activity (in Newton)
         *
         * @var float|null
         */
        public ?float $avgForce = null,
        /**
         * Max force applied in the cycling activity (in Newton)
         *
         * @var float|null
         */
        public ?float $maxForce = null,
        /**
         * Normalized force applied in the cycling activity (in Newton)
         *
         * @var float|null
         */
        public ?float $normalizedForce = null,
        /**
         * The total pool apnea breath hold time duration, in seconds
         *
         * @var float|null
         */
        public ?float $poolApneaBreathHoldDuration = null,
        /**
         * Display unit preferences reported by the device
         *
         * @var DeviceDisplayUnits|null
         */
        public ?DeviceDisplayUnits $deviceDisplayUnitsDTO = null,
        /**
         * Activity end date and time in GMT (UTC), in yyyy-MM-dd HH:mm:ss
         * format without a UTC offset suffix
         *
         * Example: '2026-08-31 22:41:22'.
         *
         * @var string|null
         */
        public ?string $endTimeGMT = null,
        /**
         * Indicates whether the dive meets the qualifying criteria.
         *
         * @var bool|null
         */
        public ?bool $qualifyingDive = null,
        /**
         * UUIDs of multiDayActivities, the activity is part of
         *
         * @var list<string>|null
         */
        public ?array $multiDayActivityUUIDs = null,
        /**
         * UUID of the activity
         *
         * Format: uuid.
         *
         * @var string|null
         */
        public ?string $activityUUID = null,
        /**
         * The carbon offset achieved with this activity expressed in grams
         *
         * @var float|null
         */
        public ?float $carbonOffset = null,
        /**
         * Calories burned due to pack weight during the activity, in
         * kilocalories
         *
         * @var int|null
         */
        public ?int $packWeightCalories = null,
        /**
         * The time spent in the standing position during a cycling activity,
         * in seconds
         *
         * @var float|null
         */
        public ?float $standingTime = null,
        /**
         * The time spent in the seated position during a cycling activity, in
         * seconds
         *
         * @var float|null
         */
        public ?float $seatedTime = null,
        /**
         * The max power while in the standing position during a cycling
         * activity, in watts
         *
         * @var float|null
         */
        public ?float $maxStandingPower = null,
        /**
         * The max power while in the seated position during a cycling
         * activity, in watts
         *
         * @var float|null
         */
        public ?float $maxSeatedPower = null,
        /**
         * The average power while in the standing position during a cycling
         * activity, in watts
         *
         * @var float|null
         */
        public ?float $avgStandingPower = null,
        /**
         * The average power while in the seated position during a cycling
         * activity, in watts
         *
         * @var float|null
         */
        public ?float $avgSeatedPower = null,
        /**
         * Indicates whether the activity is a parent activity.
         *
         * @var bool|null
         */
        public ?bool $parent = null,
        /**
         * Indicates whether the activity was a decompression dive.
         *
         * @var bool|null
         */
        public ?bool $decoDive = null,
        /**
         * Indicates whether elevation data for the activity has been
         * corrected.
         *
         * @var bool|null
         */
        public ?bool $elevationCorrected = null,
        /**
         * Indicates whether the activity is a personal record.
         *
         * @var bool|null
         */
        public ?bool $pr = null,
        /**
         * Indicates whether the activity was recorded manually.
         *
         * @var bool|null
         */
        public ?bool $manualActivity = null,
        /**
         * Indicates whether the user marked the activity as a favorite.
         *
         * @var bool|null
         */
        public ?bool $favorite = null,
        /**
         * Indicates whether calories were automatically calculated for the
         * activity.
         *
         * @var bool|null
         */
        public ?bool $autoCalcCalories = null,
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
            activityName: Hydrator::string($data, 'activityName'),
            description: Hydrator::string($data, 'description'),
            startTimeLocal: Hydrator::string($data, 'startTimeLocal'),
            startTimeGMT: Hydrator::string($data, 'startTimeGMT'),
            activityType: Hydrator::object($data, 'activityType', ActivityType::fromArray(...)),
            eventType: Hydrator::object($data, 'eventType', EventType::fromArray(...)),
            comments: Hydrator::list($data, 'comments', ActivityComment::fromArray(...)),
            isFavorite: Hydrator::bool($data, 'isFavorite'),
            isPR: Hydrator::bool($data, 'isPR'),
            isAutoCalcCalories: Hydrator::bool($data, 'isAutoCalcCalories'),
            isParent: Hydrator::bool($data, 'isParent'),
            parentId: Hydrator::int($data, 'parentId'),
            distance: Hydrator::float($data, 'distance'),
            duration: Hydrator::float($data, 'duration'),
            elapsedDuration: Hydrator::float($data, 'elapsedDuration'),
            movingDuration: Hydrator::float($data, 'movingDuration'),
            elevationGain: Hydrator::float($data, 'elevationGain'),
            elevationLoss: Hydrator::float($data, 'elevationLoss'),
            averageSpeed: Hydrator::float($data, 'averageSpeed'),
            maxSpeed: Hydrator::float($data, 'maxSpeed'),
            startLatitude: Hydrator::float($data, 'startLatitude'),
            startLongitude: Hydrator::float($data, 'startLongitude'),
            hasPolyline: Hydrator::bool($data, 'hasPolyline'),
            hasImages: Hydrator::bool($data, 'hasImages'),
            ownerId: Hydrator::int($data, 'ownerId'),
            ownerDisplayName: Hydrator::string($data, 'ownerDisplayName'),
            ownerFullName: Hydrator::string($data, 'ownerFullName'),
            ownerProfileImageUrlSmall: Hydrator::string($data, 'ownerProfileImageUrlSmall'),
            ownerProfileImageUrlMedium: Hydrator::string($data, 'ownerProfileImageUrlMedium'),
            ownerProfileImageUrlLarge: Hydrator::string($data, 'ownerProfileImageUrlLarge'),
            calories: Hydrator::float($data, 'calories'),
            bmrCalories: Hydrator::float($data, 'bmrCalories'),
            averageHR: Hydrator::float($data, 'averageHR'),
            maxHR: Hydrator::float($data, 'maxHR'),
            averageRunningCadenceInStepsPerMinute: Hydrator::float($data, 'averageRunningCadenceInStepsPerMinute'),
            maxRunningCadenceInStepsPerMinute: Hydrator::float($data, 'maxRunningCadenceInStepsPerMinute'),
            maxLapAvgRunCadence: Hydrator::float($data, 'maxLapAvgRunCadence'),
            averageBikingCadenceInRevPerMinute: Hydrator::float($data, 'averageBikingCadenceInRevPerMinute'),
            maxBikingCadenceInRevPerMinute: Hydrator::float($data, 'maxBikingCadenceInRevPerMinute'),
            averageSwimCadenceInStrokesPerMinute: Hydrator::float($data, 'averageSwimCadenceInStrokesPerMinute'),
            maxSwimCadenceInStrokesPerMinute: Hydrator::float($data, 'maxSwimCadenceInStrokesPerMinute'),
            averageSwolf: Hydrator::float($data, 'averageSwolf'),
            activeLengths: Hydrator::int($data, 'activeLengths'),
            steps: Hydrator::int($data, 'steps'),
            numberOfActivityLikes: Hydrator::int($data, 'numberOfActivityLikes'),
            numberOfActivityComments: Hydrator::int($data, 'numberOfActivityComments'),
            likedByUser: Hydrator::bool($data, 'likedByUser'),
            commentedByUser: Hydrator::bool($data, 'commentedByUser'),
            activityLikeDisplayNames: Hydrator::strings($data, 'activityLikeDisplayNames'),
            activityLikeFullNames: Hydrator::strings($data, 'activityLikeFullNames'),
            activityLikeProfileImageUrls: Hydrator::strings($data, 'activityLikeProfileImageUrls'),
            requestorRelationship: Hydrator::string($data, 'requestorRelationship'),
            privacy: Hydrator::object($data, 'privacy', AccessControlRule::fromArray(...)),
            poolLength: Hydrator::float($data, 'poolLength'),
            unitOfPoolLength: Hydrator::object($data, 'unitOfPoolLength', Unit::fromArray(...)),
            hasVideo: Hydrator::bool($data, 'hasVideo'),
            videoUrl: Hydrator::string($data, 'videoUrl'),
            beginTimestamp: Hydrator::int($data, 'beginTimestamp'),
            sportTypeId: Hydrator::int($data, 'sportTypeId'),
            avgPower: Hydrator::float($data, 'avgPower'),
            maxPower: Hydrator::float($data, 'maxPower'),
            aerobicTrainingEffect: Hydrator::float($data, 'aerobicTrainingEffect'),
            anaerobicTrainingEffect: Hydrator::float($data, 'anaerobicTrainingEffect'),
            strokes: Hydrator::float($data, 'strokes'),
            normPower: Hydrator::float($data, 'normPower'),
            leftBalance: Hydrator::float($data, 'leftBalance'),
            rightBalance: Hydrator::float($data, 'rightBalance'),
            avgLeftBalance: Hydrator::float($data, 'avgLeftBalance'),
            max20MinPower: Hydrator::float($data, 'max20MinPower'),
            avgVerticalOscillation: Hydrator::float($data, 'avgVerticalOscillation'),
            avgGroundContactTime: Hydrator::float($data, 'avgGroundContactTime'),
            avgStrideLength: Hydrator::float($data, 'avgStrideLength'),
            avgFractionalCadence: Hydrator::float($data, 'avgFractionalCadence'),
            maxFractionalCadence: Hydrator::float($data, 'maxFractionalCadence'),
            trainingStressScore: Hydrator::float($data, 'trainingStressScore'),
            intensityFactor: Hydrator::float($data, 'intensityFactor'),
            vO2MaxValue: Hydrator::float($data, 'vO2MaxValue'),
            avgVerticalRatio: Hydrator::float($data, 'avgVerticalRatio'),
            avgGroundContactBalance: Hydrator::float($data, 'avgGroundContactBalance'),
            lactateThresholdBpm: Hydrator::float($data, 'lactateThresholdBpm'),
            getlactateThresholdSpeed: Hydrator::float($data, 'getlactateThresholdSpeed'),
            maxFtp: Hydrator::float($data, 'maxFtp'),
            avgStrokeDistance: Hydrator::float($data, 'avgStrokeDistance'),
            avgStrokeCadence: Hydrator::float($data, 'avgStrokeCadence'),
            maxStrokeCadence: Hydrator::float($data, 'maxStrokeCadence'),
            avgStrokes: Hydrator::float($data, 'avgStrokes'),
            minStrokes: Hydrator::float($data, 'minStrokes'),
            minTemperature: Hydrator::float($data, 'minTemperature'),
            maxTemperature: Hydrator::float($data, 'maxTemperature'),
            minElevation: Hydrator::float($data, 'minElevation'),
            maxElevation: Hydrator::float($data, 'maxElevation'),
            avgElevation: Hydrator::float($data, 'avgElevation'),
            avgDoubleCadence: Hydrator::float($data, 'avgDoubleCadence'),
            maxDoubleCadence: Hydrator::float($data, 'maxDoubleCadence'),
            isElevationCorrected: Hydrator::bool($data, 'isElevationCorrected'),
            summarizedExerciseSets: Hydrator::list($data, 'summarizedExerciseSets', SummarizedExerciseSet::fromArray(...)),
            maxDepth: Hydrator::float($data, 'maxDepth'),
            avgDepth: Hydrator::float($data, 'avgDepth'),
            surfaceInterval: Hydrator::float($data, 'surfaceInterval'),
            startN2: Hydrator::float($data, 'startN2'),
            endN2: Hydrator::float($data, 'endN2'),
            startCns: Hydrator::float($data, 'startCns'),
            endCns: Hydrator::float($data, 'endCns'),
            isDecoDive: Hydrator::bool($data, 'isDecoDive'),
            summarizedDiveInfo: Hydrator::object($data, 'summarizedDiveInfo', SummarizedDiveInfo::fromArray(...)),
            diveCount: Hydrator::int($data, 'diveCount'),
            activityLikeAuthors: Hydrator::list($data, 'activityLikeAuthors', UserInfo::fromArray(...)),
            avgVerticalSpeed: Hydrator::float($data, 'avgVerticalSpeed'),
            maxVerticalSpeed: Hydrator::float($data, 'maxVerticalSpeed'),
            floorsClimbed: Hydrator::float($data, 'floorsClimbed'),
            floorsDescended: Hydrator::float($data, 'floorsDescended'),
            manufacturer: Hydrator::string($data, 'manufacturer'),
            diveNumber: Hydrator::int($data, 'diveNumber'),
            locationName: Hydrator::string($data, 'locationName'),
            bottomTime: Hydrator::float($data, 'bottomTime'),
            lapCount: Hydrator::int($data, 'lapCount'),
            endLatitude: Hydrator::float($data, 'endLatitude'),
            endLongitude: Hydrator::float($data, 'endLongitude'),
            flow: Hydrator::float($data, 'flow'),
            grit: Hydrator::float($data, 'grit'),
            jumpCount: Hydrator::int($data, 'jumpCount'),
            caloriesEstimated: Hydrator::float($data, 'caloriesEstimated'),
            caloriesConsumed: Hydrator::float($data, 'caloriesConsumed'),
            waterEstimated: Hydrator::float($data, 'waterEstimated'),
            waterConsumed: Hydrator::float($data, 'waterConsumed'),
            maxAvgPower_1: Hydrator::int($data, 'maxAvgPower_1'),
            maxAvgPower_2: Hydrator::int($data, 'maxAvgPower_2'),
            maxAvgPower_5: Hydrator::int($data, 'maxAvgPower_5'),
            maxAvgPower_10: Hydrator::int($data, 'maxAvgPower_10'),
            maxAvgPower_20: Hydrator::int($data, 'maxAvgPower_20'),
            maxAvgPower_30: Hydrator::int($data, 'maxAvgPower_30'),
            maxAvgPower_60: Hydrator::int($data, 'maxAvgPower_60'),
            maxAvgPower_120: Hydrator::int($data, 'maxAvgPower_120'),
            maxAvgPower_300: Hydrator::int($data, 'maxAvgPower_300'),
            maxAvgPower_600: Hydrator::int($data, 'maxAvgPower_600'),
            maxAvgPower_1200: Hydrator::int($data, 'maxAvgPower_1200'),
            maxAvgPower_1800: Hydrator::int($data, 'maxAvgPower_1800'),
            maxAvgPower_3600: Hydrator::int($data, 'maxAvgPower_3600'),
            maxAvgPower_7200: Hydrator::int($data, 'maxAvgPower_7200'),
            maxAvgPower_18000: Hydrator::int($data, 'maxAvgPower_18000'),
            excludeFromPowerCurveReports: Hydrator::bool($data, 'excludeFromPowerCurveReports'),
            totalSets: Hydrator::int($data, 'totalSets'),
            activeSets: Hydrator::int($data, 'activeSets'),
            totalReps: Hydrator::int($data, 'totalReps'),
            minRespirationRate: Hydrator::float($data, 'minRespirationRate'),
            maxRespirationRate: Hydrator::float($data, 'maxRespirationRate'),
            avgRespirationRate: Hydrator::float($data, 'avgRespirationRate'),
            trainingEffectLabel: Hydrator::string($data, 'trainingEffectLabel'),
            activityTrainingLoad: Hydrator::float($data, 'activityTrainingLoad'),
            avgFlow: Hydrator::float($data, 'avgFlow'),
            avgGrit: Hydrator::float($data, 'avgGrit'),
            minActivityLapDuration: Hydrator::float($data, 'minActivityLapDuration'),
            avgStress: Hydrator::float($data, 'avgStress'),
            startStress: Hydrator::float($data, 'startStress'),
            endStress: Hydrator::float($data, 'endStress'),
            differenceStress: Hydrator::float($data, 'differenceStress'),
            maxStress: Hydrator::float($data, 'maxStress'),
            aerobicTrainingEffectMessage: Hydrator::string($data, 'aerobicTrainingEffectMessage'),
            anaerobicTrainingEffectMessage: Hydrator::string($data, 'anaerobicTrainingEffectMessage'),
            splitSummaries: Hydrator::list($data, 'splitSummaries', MinimalSplitSummary::fromArray(...)),
            isManualActivity: Hydrator::bool($data, 'isManualActivity'),
            moderateIntensityMinutes: Hydrator::int($data, 'moderateIntensityMinutes'),
            vigorousIntensityMinutes: Hydrator::int($data, 'vigorousIntensityMinutes'),
            maxBottomTime: Hydrator::float($data, 'maxBottomTime'),
            hasSeedFirstbeatProfile: Hydrator::bool($data, 'hasSeedFirstbeatProfile'),
            avgGradeAdjustedSpeed: Hydrator::float($data, 'avgGradeAdjustedSpeed'),
            avgWheelchairCadence: Hydrator::float($data, 'avgWheelchairCadence'),
            maxWheelchairCadence: Hydrator::float($data, 'maxWheelchairCadence'),
            avgJumpRopeCadence: Hydrator::float($data, 'avgJumpRopeCadence'),
            maxJumpRopeCadence: Hydrator::float($data, 'maxJumpRopeCadence'),
            gameName: Hydrator::string($data, 'gameName'),
            differenceBodyBattery: Hydrator::int($data, 'differenceBodyBattery'),
            gameType: Hydrator::string($data, 'gameType'),
            beginPackWeight: Hydrator::float($data, 'beginPackWeight'),
            fastestSplit_1000: Hydrator::float($data, 'fastestSplit_1000'),
            fastestSplit_1609: Hydrator::float($data, 'fastestSplit_1609'),
            fastestSplit_5000: Hydrator::float($data, 'fastestSplit_5000'),
            fastestSplit_10000: Hydrator::float($data, 'fastestSplit_10000'),
            fastestSplit_21098: Hydrator::float($data, 'fastestSplit_21098'),
            fastestSplit_42195: Hydrator::float($data, 'fastestSplit_42195'),
            fastestSplit_40000: Hydrator::float($data, 'fastestSplit_40000'),
            fastestSplit_100: Hydrator::float($data, 'fastestSplit_100'),
            fastestSplit_400: Hydrator::float($data, 'fastestSplit_400'),
            fastestSplit_750: Hydrator::float($data, 'fastestSplit_750'),
            fastestSplit_1500: Hydrator::float($data, 'fastestSplit_1500'),
            fastestSplit_91: Hydrator::float($data, 'fastestSplit_91'),
            fastestSplit_457: Hydrator::float($data, 'fastestSplit_457'),
            fastestSplit_914: Hydrator::float($data, 'fastestSplit_914'),
            fastestSplit_1508: Hydrator::float($data, 'fastestSplit_1508'),
            impactLoad: Hydrator::float($data, 'impactLoad'),
            avgStepSpeedLoss: Hydrator::float($data, 'avgStepSpeedLoss'),
            avgStepSpeedLossPercent: Hydrator::float($data, 'avgStepSpeedLossPercent'),
            hrTimeInZone_1: Hydrator::float($data, 'hrTimeInZone_1'),
            hrTimeInZone_2: Hydrator::float($data, 'hrTimeInZone_2'),
            hrTimeInZone_3: Hydrator::float($data, 'hrTimeInZone_3'),
            hrTimeInZone_4: Hydrator::float($data, 'hrTimeInZone_4'),
            hrTimeInZone_5: Hydrator::float($data, 'hrTimeInZone_5'),
            powerTimeInZone_1: Hydrator::float($data, 'powerTimeInZone_1'),
            powerTimeInZone_2: Hydrator::float($data, 'powerTimeInZone_2'),
            powerTimeInZone_3: Hydrator::float($data, 'powerTimeInZone_3'),
            powerTimeInZone_4: Hydrator::float($data, 'powerTimeInZone_4'),
            powerTimeInZone_5: Hydrator::float($data, 'powerTimeInZone_5'),
            powerTimeInZone_6: Hydrator::float($data, 'powerTimeInZone_6'),
            powerTimeInZone_7: Hydrator::float($data, 'powerTimeInZone_7'),
            longestPoolApneaInterval: Hydrator::float($data, 'longestPoolApneaInterval'),
            avgForce: Hydrator::float($data, 'avgForce'),
            maxForce: Hydrator::float($data, 'maxForce'),
            normalizedForce: Hydrator::float($data, 'normalizedForce'),
            poolApneaBreathHoldDuration: Hydrator::float($data, 'poolApneaBreathHoldDuration'),
            deviceDisplayUnitsDTO: Hydrator::object($data, 'deviceDisplayUnitsDTO', DeviceDisplayUnits::fromArray(...)),
            endTimeGMT: Hydrator::string($data, 'endTimeGMT'),
            qualifyingDive: Hydrator::bool($data, 'qualifyingDive'),
            multiDayActivityUUIDs: Hydrator::strings($data, 'multiDayActivityUUIDs'),
            activityUUID: Hydrator::string($data, 'activityUUID'),
            carbonOffset: Hydrator::float($data, 'carbonOffset'),
            packWeightCalories: Hydrator::int($data, 'packWeightCalories'),
            standingTime: Hydrator::float($data, 'standingTime'),
            seatedTime: Hydrator::float($data, 'seatedTime'),
            maxStandingPower: Hydrator::float($data, 'maxStandingPower'),
            maxSeatedPower: Hydrator::float($data, 'maxSeatedPower'),
            avgStandingPower: Hydrator::float($data, 'avgStandingPower'),
            avgSeatedPower: Hydrator::float($data, 'avgSeatedPower'),
            parent: Hydrator::bool($data, 'parent'),
            decoDive: Hydrator::bool($data, 'decoDive'),
            elevationCorrected: Hydrator::bool($data, 'elevationCorrected'),
            pr: Hydrator::bool($data, 'pr'),
            manualActivity: Hydrator::bool($data, 'manualActivity'),
            favorite: Hydrator::bool($data, 'favorite'),
            autoCalcCalories: Hydrator::bool($data, 'autoCalcCalories'),
        );
    }
}
