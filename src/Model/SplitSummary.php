<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The SplitSummaryDTO schema.
 *
 * Generated from the SplitSummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SplitSummary
{
    public function __construct(
        /**
         * ISO 8601 timestamp in the local time of the activity's time zone,
         * represented without a GMT offset or trailing 'Z'
         *
         * Example: '2022-08-10T09:47:59.031'.
         *
         * @var string|null
         */
        public ?string $startTimeLocal = null,
        /**
         * ISO 8601 timestamp in UTC, represented without a GMT offset or
         * trailing 'Z'
         *
         * Example: '2022-08-10T09:47:59.031'.
         *
         * @var string|null
         */
        public ?string $startTimeGMT = null,
        /**
         * The start latitude for the split, in decimal degrees
         *
         * @var float|null
         */
        public ?float $startLatitude = null,
        /**
         * The start longitude for the split, in decimal degrees
         *
         * @var float|null
         */
        public ?float $startLongitude = null,
        /**
         * The distance for the split, in meters
         *
         * @var float|null
         */
        public ?float $distance = null,
        /**
         * The duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $duration = null,
        /**
         * The moving duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $movingDuration = null,
        /**
         * The elapsed duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $elapsedDuration = null,
        /**
         * The elevation gain for the split, in meters
         *
         * @var float|null
         */
        public ?float $elevationGain = null,
        /**
         * The elevation loss for the split, in meters
         *
         * @var float|null
         */
        public ?float $elevationLoss = null,
        /**
         * The maximum elevation for the split, in meters
         *
         * @var float|null
         */
        public ?float $maxElevation = null,
        /**
         * The minimum elevation for the split, in meters
         *
         * @var float|null
         */
        public ?float $minElevation = null,
        /**
         * Average elevation of the activity in meters
         *
         * @var float|null
         */
        public ?float $avgElevation = null,
        /**
         * The average speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $averageSpeed = null,
        /**
         * The average moving speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $averageMovingSpeed = null,
        /**
         * The maximum speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $maxSpeed = null,
        /**
         * The calories for the split, in kilocalories
         *
         * @var float|null
         */
        public ?float $calories = null,
        /**
         * The BMR calories for the split, in kilocalories
         *
         * @var float|null
         */
        public ?float $bmrCalories = null,
        /**
         * The average heart rate for the split, in beats per minute
         *
         * @var float|null
         */
        public ?float $averageHR = null,
        /**
         * The maximum heart rate for the split, in beats per minute
         *
         * @var float|null
         */
        public ?float $maxHR = null,
        /**
         * The minimum heart rate for the split, in beats per minute
         *
         * @var float|null
         */
        public ?float $minHR = null,
        /**
         * The average run cadence for the split, in steps per minute
         *
         * @var float|null
         */
        public ?float $averageRunCadence = null,
        /**
         * The maximum run cadence for the split, in steps per minute
         *
         * @var float|null
         */
        public ?float $maxRunCadence = null,
        /**
         * The maximum lap average run cadence for the split, in steps per
         * minute
         *
         * @var float|null
         */
        public ?float $maxLapAvgRunCadence = null,
        /**
         * The average bike cadence for the split, in revolutions per minute
         *
         * @var float|null
         */
        public ?float $averageBikeCadence = null,
        /**
         * The maximum bike cadence for the split, in revolutions per minute
         *
         * @var float|null
         */
        public ?float $maxBikeCadence = null,
        /**
         * The average swim cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $averageSwimCadence = null,
        /**
         * The maximum swim cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $maxSwimCadence = null,
        /**
         * The average temperature for the split, in degrees Celsius
         *
         * @var float|null
         */
        public ?float $averageTemperature = null,
        /**
         * The maximum temperature for the split, in degrees Celsius
         *
         * @var float|null
         */
        public ?float $maxTemperature = null,
        /**
         * The minimum temperature for the split, in degrees Celsius
         *
         * @var float|null
         */
        public ?float $minTemperature = null,
        /**
         * The average power for the split, in watts
         *
         * @var float|null
         */
        public ?float $averagePower = null,
        /**
         * The maximum power for the split, in watts
         *
         * @var float|null
         */
        public ?float $maxPower = null,
        /**
         * The maximum power twenty minutes for the split, in watts
         *
         * @var float|null
         */
        public ?float $maxPowerTwentyMinutes = null,
        /**
         * The minimum power for the split, in watts
         *
         * @var float|null
         */
        public ?float $minPower = null,
        /**
         * The normalized power for the split, in watts
         *
         * @var float|null
         */
        public ?float $normalizedPower = null,
        /**
         * The functional threshold power for the split, in watts
         *
         * @var float|null
         */
        public ?float $functionalThresholdPower = null,
        /**
         * The total work for the split, in kilocalories
         *
         * @var float|null
         */
        public ?float $totalWork = null,
        /**
         * The left balance for the split
         *
         * @var float|null
         */
        public ?float $leftBalance = null,
        /**
         * The right balance for the split
         *
         * @var float|null
         */
        public ?float $rightBalance = null,
        /**
         * The left torque effectiveness for the split
         *
         * @var float|null
         */
        public ?float $leftTorqueEffectiveness = null,
        /**
         * The right torque effectiveness for the split
         *
         * @var float|null
         */
        public ?float $rightTorqueEffectiveness = null,
        /**
         * The left pedal smoothness for the split
         *
         * @var float|null
         */
        public ?float $leftPedalSmoothness = null,
        /**
         * The right pedal smoothness for the split
         *
         * @var float|null
         */
        public ?float $rightPedalSmoothness = null,
        /**
         * The ground contact time for the split, in milliseconds
         *
         * @var float|null
         */
        public ?float $groundContactTime = null,
        /**
         * The ground contact balance left for the split
         *
         * @var float|null
         */
        public ?float $groundContactBalanceLeft = null,
        /**
         * Stride length for the split, in centimeters
         *
         * @var float|null
         */
        public ?float $strideLength = null,
        /**
         * The vertical oscillation for the split, in centimeters
         *
         * @var float|null
         */
        public ?float $verticalOscillation = null,
        /**
         * The training effect for the split
         *
         * @var float|null
         */
        public ?float $trainingEffect = null,
        /**
         * The anaerobic training effect for the split
         *
         * @var float|null
         */
        public ?float $anaerobicTrainingEffect = null,
        /**
         * Aerobic training-effect classification for the activity
         *
         * One of: MINOR_AEROBIC_BENEFIT_0, MAINTAINING_AEROBIC_FITNESS_1,
         * IMPROVING_AEROBIC_FITNESS_2, HIGHLY_IMPROVING_AEROBIC_FITNESS_3,
         * OVERREACHING_4, RECOVERY_5, MINOR_AEROBIC_BENEFIT_6,
         * MAINTAINING_AEROBIC_BASE_7, IMPROVING_AEROBIC_BASE_8,
         * IMPROVING_AEROBIC_ENDURANCE_9,
         * HIGHLY_IMPROVING_AEROBIC_ENDURANCE_10, OVERREACHING_11,
         * IMPROVING_LACTATE_THRESHOLD_12,
         * HIGHLY_IMPROVING_LACTATE_THRESHOLD_13, OVERREACHING_14,
         * IMPROVING_VO2_MAX_15, HIGHLY_IMPROVING_VO2_MAX_16, OVERREACHING_17,
         * NO_AEROBIC_BENEFIT_18, MAINTAINING_LACTATE_THRESHOLD_19,
         * MAINTAINING_VO2_MAX_20, MAINTAINING_TEMPO_21, IMPACTING_TEMPO_22,
         * HIGHLY_IMPACTING_TEMPO_23, OVERREACHING_TEMPO_24.
         *
         * @var string|null
         */
        public ?string $aerobicTrainingEffectMessage = null,
        /**
         * Anaerobic training-effect classification for the activity
         *
         * One of: NO_ANAEROBIC_BENEFIT_0, MAINTAINING_ANAEROBIC_BASE_1,
         * IMPROVING_ANAEROBIC_BASE_2,
         * HIGHLY_IMPROVING_ANAEROBIC_CAPACITY_AND_POWER_3, OVERREACHING_4,
         * MINOR_FAST_FORCE_BENEFIT_5, MAINTAINING_FAST_FORCE_PRODUCTION_6,
         * MAINTAINING_ANAEROBIC_POWER_7,
         * IMPROVING_ANAEROBIC_CAPACITY_AND_POWER_8,
         * MINOR_FAST_FORCE_BENEFIT_9,
         * MAINTAINING_ECONOMY_AND_ANAEROBIC_BASE_10,
         * IMPROVING_ECONOMY_AND_ANAEROBIC_BASE_11,
         * IMPROVING_ANAEROBIC_CAPACITY_AND_SPEED_12,
         * HIGHLY_IMPROVING_ANAEROBIC_CAPACITY_AND_SPEED_13,
         * HIGHLY_IMPROVING_ECONOMY_AND_ANAEROBIC_BASE_14,
         * MINOR_ANAEROBIC_BENEFIT_15, OVERREACHING_SPEED_16.
         *
         * @var string|null
         */
        public ?string $anaerobicTrainingEffectMessage = null,
        /**
         * The training stress score for the split
         *
         * @var float|null
         */
        public ?float $trainingStressScore = null,
        /**
         * The intensity factor for the split, in percent
         *
         * @var float|null
         */
        public ?float $intensityFactor = null,
        /**
         * Pool length; its unit is provided by unitOfPoolLength.
         *
         * @var float|null
         */
        public ?float $poolLength = null,
        /**
         * Number of active lengths recorded for the split
         *
         * @var int|null
         */
        public ?int $numberOfActiveLengths = null,
        /**
         * Unit used for the pool length value
         *
         * @var Unit|null
         */
        public ?Unit $unitOfPoolLength = null,
        /**
         * Total number of strokes recorded for the split
         *
         * @var int|null
         */
        public ?int $totalNumberOfStrokes = null,
        /**
         * Average number of strokes per active length for the split
         *
         * @var float|null
         */
        public ?float $averageStrokes = null,
        /**
         * Minimum number of strokes recorded for a length in the split
         *
         * @var float|null
         */
        public ?float $minimumStrokes = null,
        /**
         * The average SWOLF for the split
         *
         * @var float|null
         */
        public ?float $averageSWOLF = null,
        /**
         * The minimum SWOLF for the split
         *
         * @var float|null
         */
        public ?float $minSWOLF = null,
        /**
         * The stroke distance for the split, in meters
         *
         * @var float|null
         */
        public ?float $strokeDistance = null,
        /**
         * Number of standing periods recorded for the split
         *
         * @var int|null
         */
        public ?int $standingCount = null,
        /**
         * The seated time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $seatedTime = null,
        /**
         * The standing time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $standingTime = null,
        /**
         * The maximum seated power for the split, in watts
         *
         * @var float|null
         */
        public ?float $maxSeatedPower = null,
        /**
         * The maximum standing power for the split, in watts
         *
         * @var float|null
         */
        public ?float $maxStandingPower = null,
        /**
         * The average seated power for the split, in watts
         *
         * @var float|null
         */
        public ?float $averageSeatedPower = null,
        /**
         * The average standing power for the split, in watts
         *
         * @var float|null
         */
        public ?float $averageStandingPower = null,
        /**
         * The maximum seated cadence for the split, in revolutions per minute
         *
         * @var float|null
         */
        public ?float $maxSeatedCadence = null,
        /**
         * The maximum standing cadence for the split, in revolutions per
         * minute
         *
         * @var float|null
         */
        public ?float $maxStandingCadence = null,
        /**
         * The average seated cadence for the split, in revolutions per minute
         *
         * @var float|null
         */
        public ?float $averageSeatedCadence = null,
        /**
         * The average standing cadence for the split, in revolutions per
         * minute
         *
         * @var float|null
         */
        public ?float $averageStandingCadence = null,
        /**
         * The left power phase start for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhaseStart = null,
        /**
         * The left power phase end for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhaseEnd = null,
        /**
         * The left power phase arc length for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhaseArcLength = null,
        /**
         * The left power phase arc center for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhaseArcCenter = null,
        /**
         * The left power phase peak start for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhasePeakStart = null,
        /**
         * The left power phase peak end for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhasePeakEnd = null,
        /**
         * The left power phase peak arc length for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhasePeakArcLength = null,
        /**
         * The left power phase peak arc center for the split
         *
         * @var float|null
         */
        public ?float $leftPowerPhasePeakArcCenter = null,
        /**
         * The left platform center offset for the split, in millimeters
         *
         * @var float|null
         */
        public ?float $leftPlatformCenterOffset = null,
        /**
         * The right power phase start for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhaseStart = null,
        /**
         * The right power phase end for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhaseEnd = null,
        /**
         * The right power phase arc length for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhaseArcLength = null,
        /**
         * The right power phase arc center for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhaseArcCenter = null,
        /**
         * The right power phase peak start for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhasePeakStart = null,
        /**
         * The right power phase peak end for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhasePeakEnd = null,
        /**
         * The right power phase peak arc length for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhasePeakArcLength = null,
        /**
         * The right power phase peak arc center for the split
         *
         * @var float|null
         */
        public ?float $rightPowerPhasePeakArcCenter = null,
        /**
         * The right platform center offset for the split, in millimeters
         *
         * @var float|null
         */
        public ?float $rightPlatformCenterOffset = null,
        /**
         * The lactate threshold heart rate for the split, in beats per minute
         *
         * @var float|null
         */
        public ?float $lactateThresholdHeartRate = null,
        /**
         * The average G-force for the split, in g
         *
         * @var float|null
         */
        public ?float $averageGforce = null,
        /**
         * The maximum G-force for the split, in g
         *
         * @var float|null
         */
        public ?float $maxGforce = null,
        /**
         * The vertical ratio for the split
         *
         * @var float|null
         */
        public ?float $verticalRatio = null,
        /**
         * The lactate threshold speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $lactateThresholdSpeed = null,
        /**
         * The direct functional threshold power for the split, in watts
         *
         * @var float|null
         */
        public ?float $directFunctionalThresholdPower = null,
        /**
         * Distance traveled per stroke for the split, in meters
         *
         * @var float|null
         */
        public ?float $distancePerStroke = null,
        /**
         * The stroke cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $strokeCadence = null,
        /**
         * The average stroke distance for the split, in meters
         *
         * @var float|null
         */
        public ?float $averageStrokeDistance = null,
        /**
         * The average stroke cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $averageStrokeCadence = null,
        /**
         * The maximum stroke cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $maxStrokeCadence = null,
        /**
         * The rider position for the split
         *
         * @var int|null
         */
        public ?int $riderPosition = null,
        /**
         * Numeric representation of the activity start time in GMT
         *
         * @var float|null
         */
        public ?float $startTimeGMTDoubleValue = null,
        /**
         * Total number of exercise repetitions recorded for the split
         *
         * @var int|null
         */
        public ?int $totalExerciseReps = null,
        /**
         * Total number of repetitions recorded for the split
         *
         * @var int|null
         */
        public ?int $totalReps = null,
        /**
         * Total number of exercise sets recorded for the split
         *
         * @var int|null
         */
        public ?int $totalSets = null,
        /**
         * Number of active exercise sets recorded for the split
         *
         * @var int|null
         */
        public ?int $activeSets = null,
        /**
         * Maximum repetition count recorded for a lap in the split
         *
         * @var int|null
         */
        public ?int $maxLapRepCount = null,
        /**
         * The maximum depth for the split, in meters
         *
         * @var float|null
         */
        public ?float $maxDepth = null,
        /**
         * The average depth for the split, in meters
         *
         * @var float|null
         */
        public ?float $averageDepth = null,
        /**
         * The surface interval for the split, in seconds
         *
         * @var float|null
         */
        public ?float $surfaceInterval = null,
        /**
         * The start CNS for the split
         *
         * @var float|null
         */
        public ?float $startCns = null,
        /**
         * The end CNS for the split
         *
         * @var float|null
         */
        public ?float $endCns = null,
        /**
         * The start N2 for the split
         *
         * @var float|null
         */
        public ?float $startN2 = null,
        /**
         * The end N2 for the split
         *
         * @var float|null
         */
        public ?float $endN2 = null,
        /**
         * The bottom time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $bottomTime = null,
        /**
         * The maximum bottom time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $maxBottomTime = null,
        /**
         * The dive alert associated with the split
         *
         * @var string|null
         */
        public ?string $diveAlert = null,
        /**
         * The end latitude for the split, in decimal degrees
         *
         * @var float|null
         */
        public ?float $endLatitude = null,
        /**
         * The end longitude for the split, in decimal degrees
         *
         * @var float|null
         */
        public ?float $endLongitude = null,
        /**
         * Indicates whether the dive was a decompression dive.
         *
         * @var bool|null
         */
        public ?bool $isDecoDive = null,
        /**
         * Number of floors climbed during the split
         *
         * @var float|null
         */
        public ?float $floorsClimbed = null,
        /**
         * Number of floors descended during the split
         *
         * @var float|null
         */
        public ?float $floorsDescended = null,
        /**
         * The average vertical speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $avgVerticalSpeed = null,
        /**
         * The maximum vertical speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $maxVerticalSpeed = null,
        /**
         * The perceived workout effort for the split
         *
         * @var int|null
         */
        public ?int $perceivedWorkoutEffort = null,
        /**
         * The flow for the split
         *
         * @var float|null
         */
        public ?float $flow = null,
        /**
         * The grit for the split
         *
         * @var float|null
         */
        public ?float $grit = null,
        /**
         * Number of jumps recorded for the split
         *
         * @var int|null
         */
        public ?int $jumpCount = null,
        /**
         * The calories estimated for the split, in kilocalories
         *
         * @var float|null
         */
        public ?float $caloriesEstimated = null,
        /**
         * The calories consumed for the split, in kilocalories
         *
         * @var float|null
         */
        public ?float $caloriesConsumed = null,
        /**
         * The water estimated for the split, in milliliters
         *
         * @var float|null
         */
        public ?float $waterEstimated = null,
        /**
         * The water consumed for the split, in milliliters
         *
         * @var float|null
         */
        public ?float $waterConsumed = null,
        /**
         * The minimum respiration rate for the split, in breaths per minute
         *
         * @var float|null
         */
        public ?float $minRespirationRate = null,
        /**
         * The maximum respiration rate for the split, in breaths per minute
         *
         * @var float|null
         */
        public ?float $maxRespirationRate = null,
        /**
         * The average respiration rate for the split, in breaths per minute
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
         * The activity training load for the split
         *
         * @var float|null
         */
        public ?float $activityTrainingLoad = null,
        /**
         * The average flow for the split
         *
         * @var float|null
         */
        public ?float $avgFlow = null,
        /**
         * The average grit for the split
         *
         * @var float|null
         */
        public ?float $avgGrit = null,
        /**
         * The minimum activity lap duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $minActivityLapDuration = null,
        /**
         * The start stress for the split
         *
         * @var float|null
         */
        public ?float $startStress = null,
        /**
         * The end stress for the split
         *
         * @var float|null
         */
        public ?float $endStress = null,
        /**
         * The difference stress for the split
         *
         * @var float|null
         */
        public ?float $differenceStress = null,
        /**
         * The direct workout feel for the split
         *
         * @var int|null
         */
        public ?int $directWorkoutFeel = null,
        /**
         * The direct workout RPE for the split
         *
         * @var int|null
         */
        public ?int $directWorkoutRpe = null,
        /**
         * The direct workout compliance score for the split
         *
         * @var int|null
         */
        public ?int $directWorkoutComplianceScore = null,
        /**
         * The target duration for the split, in seconds
         *
         * @var float|null
         */
        public ?float $targetDuration = null,
        /**
         * The target distance for the split, in meters
         *
         * @var float|null
         */
        public ?float $targetDistance = null,
        /**
         * The target average speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $targetAverageSpeed = null,
        /**
         * Total moderate-intensity activity time for the split, in minutes.
         *
         * @var int|null
         */
        public ?int $moderateIntensityMinutes = null,
        /**
         * Total vigorous-intensity activity time for the split, in minutes.
         *
         * @var int|null
         */
        public ?int $vigorousIntensityMinutes = null,
        /**
         * Total number of steps recorded for the split
         *
         * @var int|null
         */
        public ?int $steps = null,
        /**
         * The average stress for the split
         *
         * @var float|null
         */
        public ?float $avgStress = null,
        /**
         * The maximum stress for the split
         *
         * @var float|null
         */
        public ?float $maxStress = null,
        /**
         * The recovery heart rate for the split, in beats per minute
         *
         * @var int|null
         */
        public ?int $recoveryHeartRate = null,
        /**
         * The begin potential stamina for the split
         *
         * @var float|null
         */
        public ?float $beginPotentialStamina = null,
        /**
         * The end potential stamina for the split
         *
         * @var float|null
         */
        public ?float $endPotentialStamina = null,
        /**
         * The minimum available stamina for the split
         *
         * @var float|null
         */
        public ?float $minAvailableStamina = null,
        /**
         * The gain solar activity time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $gainSolarActivityTime = null,
        /**
         * The average solar charge percent for the split
         *
         * @var float|null
         */
        public ?float $avgSolarChargePercent = null,
        /**
         * The average ebike assist level percent for the split
         *
         * @var float|null
         */
        public ?float $avgEbikeAssistLevelPercent = null,
        /**
         * The average grade adjusted speed for the split, in meters per second
         *
         * @var float|null
         */
        public ?float $avgGradeAdjustedSpeed = null,
        /**
         * The average wheelchair cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $avgWheelchairCadence = null,
        /**
         * The maximum wheelchair cadence for the split, in strokes per minute
         *
         * @var float|null
         */
        public ?float $maxWheelchairCadence = null,
        /**
         * The average jump rope cadence for the split, in repetitions per
         * minute
         *
         * @var float|null
         */
        public ?float $avgJumpRopeCadence = null,
        /**
         * The maximum jump rope cadence for the split, in repetitions per
         * minute
         *
         * @var float|null
         */
        public ?float $maxJumpRopeCadence = null,
        /**
         * The average elapsed duration vertical speed for the split, in meters
         * per second
         *
         * @var float|null
         */
        public ?float $avgElapsedDurationVerticalSpeed = null,
        /**
         * The surface type unpaved percentage for the split
         *
         * @var float|null
         */
        public ?float $surfaceTypeUnpavedPercentage = null,
        /**
         * The body battery difference between the start and end of the
         * activity
         *
         * @var int|null
         */
        public ?int $differenceBodyBattery = null,
        /**
         * Pack weight (in grams) carried by the user at the start of the
         * activity
         *
         * @var float|null
         */
        public ?float $beginPackWeight = null,
        /**
         * Mechanical impact on the body post activity(equivalent distance in
         * meters)
         *
         * @var float|null
         */
        public ?float $impactLoad = null,
        /**
         * Step Speed Loss metric for a running activity (distance in meters)
         *
         * @var float|null
         */
        public ?float $stepSpeedLoss = null,
        /**
         * Step Speed Loss Percentage metric for a running activity (in
         * percentage)
         *
         * @var float|null
         */
        public ?float $stepSpeedLossPercent = null,
        /**
         * Number of dives recorded in the split
         *
         * @var int|null
         */
        public ?int $diveCount = null,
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
         * The average saturated pulse Ox value, in percentage
         *
         * @var int|null
         */
        public ?int $avgSpo2 = null,
        /**
         * The minimum saturated pulse Ox value, in percentage
         *
         * @var int|null
         */
        public ?int $minSpo2 = null,
        /**
         * The maximum saturated pulse Ox value, in percentage
         *
         * @var int|null
         */
        public ?int $maxSpo2 = null,
        /**
         * The carbon offset of the activity expressed in grams of CO2
         *
         * @var float|null
         */
        public ?float $carbonOffset = null,
        /**
         * Calories burned due to pack weight during the split, in kilocalories
         *
         * @var int|null
         */
        public ?int $packWeightCalories = null,
        /**
         * Message index for the split
         *
         * @var int|null
         */
        public ?int $messageIndex = null,
        /**
         * Identifies the activity feature represented by the split's data,
         * such as an interval, climb, or dive.
         *
         * One of: PACE_PRO_SPLIT, ASCENT_SPLIT, DESCENT_SPLIT,
         * INTERVAL_ACTIVE, INTERVAL_REST, INTERVAL_WARMUP, INTERVAL_COOLDOWN,
         * INTERVAL_RECOVERY, INTERVAL_OTHER, CLIMB_ACTIVE, CLIMB_REST,
         * SURF_ACTIVE, RUN_ACTIVE, RUN_REST, WORKOUT_ROUND, LIVE_EVENT_SPLIT,
         * POWER_GUIDANCE_SPLIT, RWD_RUN, RWD_WALK, CLIMB_PRO_CYCLING_CLIMB,
         * CLIMB_PRO_CYCLING_CLIMB_SECTION, WINDSURF_ACTIVE, RWD_STAND,
         * TRANSITION, SWIM_STRAIGHTNESS, ROUND_ACTIVE, ROUND_REST,
         * SKI_LIFT_SPLIT, SKI_RUN_SPLIT, OBSTACLE, CYCLING_GROUP_RIDE, DIVE,
         * DIVE_SECTION, SURFACE_TYPE_UNPAVED, DYNAMIC_APNEA_DIVE,
         * DYNAMIC_APNEA_STA, DYNAMIC_APNEA_REST, MARKER_MILE,
         * MARKER_KILOMETER, MARKER_HALF_MARATHON, MARKER_MANUAL,
         * SURFACE_TYPE_PAVED, TIMING_GATE, TIMING_RUN,
         * VIRTUAL_ACTIVITY_SECTION, DOWNHILL_RUN, DOWNHILL_LIFT,
         * SKI_RUN_SPLIT_SECTION, PROVISIONAL_END, TRAIL_DIFFICULTY_SECTION,
         * SHOT_TIMER_SET, SHOT_TIMER_SHOT, DYNAMIC_APNEA_BREATHEUP,
         * DYNAMIC_APNEA_SURFACE, MARKER_5K, PACK_WEIGHT, INTERVAL_WALK,
         * DANCE_ACTIVE, DANCE_REST.
         *
         * @var string|null
         */
        public ?string $splitType = null,
        /**
         * Number of splits represented by this summary
         *
         * @var int|null
         */
        public ?int $noOfSplits = null,
        /**
         * The average power target for the split, in watts
         *
         * @var float|null
         */
        public ?float $averagePowerTarget = null,
        /**
         * Number of falls recorded in the split
         *
         * @var int|null
         */
        public ?int $numFalls = null,
        /**
         * Number of climbing routes completed in the split
         *
         * @var int|null
         */
        public ?int $numClimbSends = null,
        /**
         * Number of climbing attempts in the split
         *
         * @var int|null
         */
        public ?int $numClimbsAttempted = null,
        /**
         * Number of climbs completed in the split
         *
         * @var int|null
         */
        public ?int $numClimbsCompleted = null,
        /**
         * The maximum elevation gain for the split, in meters
         *
         * @var float|null
         */
        public ?float $maxElevationGain = null,
        /**
         * The average elevation gain for the split, in meters
         *
         * @var float|null
         */
        public ?float $averageElevationGain = null,
        /**
         * The maximum distance for the split, in meters
         *
         * @var int|null
         */
        public ?int $maxDistance = null,
        /**
         * Same as maxDistance, but without precision loss, in meters
         *
         * @var float|null
         */
        public ?float $maxDistanceWithPrecision = null,
        /**
         * Maximum grade value and its grading scale for the split
         *
         * @var GradeValue|null
         */
        public ?GradeValue $maxGradeValue = null,
        /**
         * Activity mode associated with the split
         *
         * One of: ADVANCED, SIMPLE.
         *
         * @var string|null
         */
        public ?string $mode = null,
        /**
         * The number of games won for the session
         *
         * @var int|null
         */
        public ?int $gamesWon = null,
        /**
         * Swim straightness score for the split
         *
         * @var int|null
         */
        public ?int $swimStraightnessScore = null,
        /**
         * Additional distance caused by deviations from a straight swim path,
         * in meters
         *
         * @var float|null
         */
        public ?float $swimStraightnessExtraDistance = null,
        /**
         * The weighted mean best five maximum speed over ten seconds for the
         * split, in meters per second
         *
         * @var float|null
         */
        public ?float $weightedMeanBestFiveMaxSpeedOverTenSeconds = null,
        /**
         * Maximum piste difficulty rating recorded in the split
         *
         * One of: GREEN, BLUE, RED, BLACK, DOUBLE_BLACK.
         *
         * @var string|null
         */
        public ?string $maxPisteDifficulty = null,
        /**
         * Average reaction time for the split, in seconds
         *
         * @var float|null
         */
        public ?float $avgReactionTime = null,
        /**
         * The minimum reaction time for starting a rep, in seconds
         *
         * @var float|null
         */
        public ?float $minReactionTime = null,
        /**
         * Average step frequency during the split, in steps per minute
         *
         * @var float|null
         */
        public ?float $avgStepFrequency = null,
        /**
         * The maximum frequency of steps during the activity, in steps per
         * minute
         *
         * @var float|null
         */
        public ?float $maxStepFrequency = null,
        /**
         * The ratio of ground contact time to air time, as a percent
         *
         * @var float|null
         */
        public ?float $gctAirTimeRatio = null,
        /**
         * The maximum acceleration during the activity, in meters per second
         * squared
         *
         * @var float|null
         */
        public ?float $maxAcceleration = null,
        /**
         * The average of the maximum accelerations during the activity, in
         * meters per second squared
         *
         * @var float|null
         */
        public ?float $avgMaxAcceleration = null,
        /**
         * The average of the maximum speeds during the activity, in meters per
         * second
         *
         * @var float|null
         */
        public ?float $avgMaxSpeed = null,
        /**
         * Minimum stance (ground-contact) time for the split, in milliseconds
         *
         * @var float|null
         */
        public ?float $minStanceTime = null,
        /**
         * Average stance (ground-contact) time for the split, in milliseconds
         *
         * @var float|null
         */
        public ?float $avgStanceTime = null,
        /**
         * The average stance time (ground contact time) percent
         *
         * @var float|null
         */
        public ?float $avgStanceTimePercent = null,
        /**
         * Average step length for the split, in meters
         *
         * @var float|null
         */
        public ?float $avgStepLength = null,
        /**
         * Maximum step length for the split, in meters
         *
         * @var float|null
         */
        public ?float $maxStepLength = null,
        /**
         * The average distance to reach the max speed of a split, in meters
         *
         * @var float|null
         */
        public ?float $avgDistanceToMaxSpeed = null,
        /**
         * The average pack weight for the split, in grams
         *
         * @var int|null
         */
        public ?int $avgPackWeight = null,
        /**
         * The maximum pack weight for the split, in grams
         *
         * @var int|null
         */
        public ?int $maxPackWeight = null,
        /**
         * The maximum duration in seconds
         *
         * @var float|null
         */
        public ?float $maxDuration = null,
        /**
         * Indicates whether the activity was a decompression dive.
         *
         * @var bool|null
         */
        public ?bool $decoDive = null,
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
            startTimeLocal: Hydrator::string($data, 'startTimeLocal'),
            startTimeGMT: Hydrator::string($data, 'startTimeGMT'),
            startLatitude: Hydrator::float($data, 'startLatitude'),
            startLongitude: Hydrator::float($data, 'startLongitude'),
            distance: Hydrator::float($data, 'distance'),
            duration: Hydrator::float($data, 'duration'),
            movingDuration: Hydrator::float($data, 'movingDuration'),
            elapsedDuration: Hydrator::float($data, 'elapsedDuration'),
            elevationGain: Hydrator::float($data, 'elevationGain'),
            elevationLoss: Hydrator::float($data, 'elevationLoss'),
            maxElevation: Hydrator::float($data, 'maxElevation'),
            minElevation: Hydrator::float($data, 'minElevation'),
            avgElevation: Hydrator::float($data, 'avgElevation'),
            averageSpeed: Hydrator::float($data, 'averageSpeed'),
            averageMovingSpeed: Hydrator::float($data, 'averageMovingSpeed'),
            maxSpeed: Hydrator::float($data, 'maxSpeed'),
            calories: Hydrator::float($data, 'calories'),
            bmrCalories: Hydrator::float($data, 'bmrCalories'),
            averageHR: Hydrator::float($data, 'averageHR'),
            maxHR: Hydrator::float($data, 'maxHR'),
            minHR: Hydrator::float($data, 'minHR'),
            averageRunCadence: Hydrator::float($data, 'averageRunCadence'),
            maxRunCadence: Hydrator::float($data, 'maxRunCadence'),
            maxLapAvgRunCadence: Hydrator::float($data, 'maxLapAvgRunCadence'),
            averageBikeCadence: Hydrator::float($data, 'averageBikeCadence'),
            maxBikeCadence: Hydrator::float($data, 'maxBikeCadence'),
            averageSwimCadence: Hydrator::float($data, 'averageSwimCadence'),
            maxSwimCadence: Hydrator::float($data, 'maxSwimCadence'),
            averageTemperature: Hydrator::float($data, 'averageTemperature'),
            maxTemperature: Hydrator::float($data, 'maxTemperature'),
            minTemperature: Hydrator::float($data, 'minTemperature'),
            averagePower: Hydrator::float($data, 'averagePower'),
            maxPower: Hydrator::float($data, 'maxPower'),
            maxPowerTwentyMinutes: Hydrator::float($data, 'maxPowerTwentyMinutes'),
            minPower: Hydrator::float($data, 'minPower'),
            normalizedPower: Hydrator::float($data, 'normalizedPower'),
            functionalThresholdPower: Hydrator::float($data, 'functionalThresholdPower'),
            totalWork: Hydrator::float($data, 'totalWork'),
            leftBalance: Hydrator::float($data, 'leftBalance'),
            rightBalance: Hydrator::float($data, 'rightBalance'),
            leftTorqueEffectiveness: Hydrator::float($data, 'leftTorqueEffectiveness'),
            rightTorqueEffectiveness: Hydrator::float($data, 'rightTorqueEffectiveness'),
            leftPedalSmoothness: Hydrator::float($data, 'leftPedalSmoothness'),
            rightPedalSmoothness: Hydrator::float($data, 'rightPedalSmoothness'),
            groundContactTime: Hydrator::float($data, 'groundContactTime'),
            groundContactBalanceLeft: Hydrator::float($data, 'groundContactBalanceLeft'),
            strideLength: Hydrator::float($data, 'strideLength'),
            verticalOscillation: Hydrator::float($data, 'verticalOscillation'),
            trainingEffect: Hydrator::float($data, 'trainingEffect'),
            anaerobicTrainingEffect: Hydrator::float($data, 'anaerobicTrainingEffect'),
            aerobicTrainingEffectMessage: Hydrator::string($data, 'aerobicTrainingEffectMessage'),
            anaerobicTrainingEffectMessage: Hydrator::string($data, 'anaerobicTrainingEffectMessage'),
            trainingStressScore: Hydrator::float($data, 'trainingStressScore'),
            intensityFactor: Hydrator::float($data, 'intensityFactor'),
            poolLength: Hydrator::float($data, 'poolLength'),
            numberOfActiveLengths: Hydrator::int($data, 'numberOfActiveLengths'),
            unitOfPoolLength: Hydrator::object($data, 'unitOfPoolLength', Unit::fromArray(...)),
            totalNumberOfStrokes: Hydrator::int($data, 'totalNumberOfStrokes'),
            averageStrokes: Hydrator::float($data, 'averageStrokes'),
            minimumStrokes: Hydrator::float($data, 'minimumStrokes'),
            averageSWOLF: Hydrator::float($data, 'averageSWOLF'),
            minSWOLF: Hydrator::float($data, 'minSWOLF'),
            strokeDistance: Hydrator::float($data, 'strokeDistance'),
            standingCount: Hydrator::int($data, 'standingCount'),
            seatedTime: Hydrator::float($data, 'seatedTime'),
            standingTime: Hydrator::float($data, 'standingTime'),
            maxSeatedPower: Hydrator::float($data, 'maxSeatedPower'),
            maxStandingPower: Hydrator::float($data, 'maxStandingPower'),
            averageSeatedPower: Hydrator::float($data, 'averageSeatedPower'),
            averageStandingPower: Hydrator::float($data, 'averageStandingPower'),
            maxSeatedCadence: Hydrator::float($data, 'maxSeatedCadence'),
            maxStandingCadence: Hydrator::float($data, 'maxStandingCadence'),
            averageSeatedCadence: Hydrator::float($data, 'averageSeatedCadence'),
            averageStandingCadence: Hydrator::float($data, 'averageStandingCadence'),
            leftPowerPhaseStart: Hydrator::float($data, 'leftPowerPhaseStart'),
            leftPowerPhaseEnd: Hydrator::float($data, 'leftPowerPhaseEnd'),
            leftPowerPhaseArcLength: Hydrator::float($data, 'leftPowerPhaseArcLength'),
            leftPowerPhaseArcCenter: Hydrator::float($data, 'leftPowerPhaseArcCenter'),
            leftPowerPhasePeakStart: Hydrator::float($data, 'leftPowerPhasePeakStart'),
            leftPowerPhasePeakEnd: Hydrator::float($data, 'leftPowerPhasePeakEnd'),
            leftPowerPhasePeakArcLength: Hydrator::float($data, 'leftPowerPhasePeakArcLength'),
            leftPowerPhasePeakArcCenter: Hydrator::float($data, 'leftPowerPhasePeakArcCenter'),
            leftPlatformCenterOffset: Hydrator::float($data, 'leftPlatformCenterOffset'),
            rightPowerPhaseStart: Hydrator::float($data, 'rightPowerPhaseStart'),
            rightPowerPhaseEnd: Hydrator::float($data, 'rightPowerPhaseEnd'),
            rightPowerPhaseArcLength: Hydrator::float($data, 'rightPowerPhaseArcLength'),
            rightPowerPhaseArcCenter: Hydrator::float($data, 'rightPowerPhaseArcCenter'),
            rightPowerPhasePeakStart: Hydrator::float($data, 'rightPowerPhasePeakStart'),
            rightPowerPhasePeakEnd: Hydrator::float($data, 'rightPowerPhasePeakEnd'),
            rightPowerPhasePeakArcLength: Hydrator::float($data, 'rightPowerPhasePeakArcLength'),
            rightPowerPhasePeakArcCenter: Hydrator::float($data, 'rightPowerPhasePeakArcCenter'),
            rightPlatformCenterOffset: Hydrator::float($data, 'rightPlatformCenterOffset'),
            lactateThresholdHeartRate: Hydrator::float($data, 'lactateThresholdHeartRate'),
            averageGforce: Hydrator::float($data, 'averageGforce'),
            maxGforce: Hydrator::float($data, 'maxGforce'),
            verticalRatio: Hydrator::float($data, 'verticalRatio'),
            lactateThresholdSpeed: Hydrator::float($data, 'lactateThresholdSpeed'),
            directFunctionalThresholdPower: Hydrator::float($data, 'directFunctionalThresholdPower'),
            distancePerStroke: Hydrator::float($data, 'distancePerStroke'),
            strokeCadence: Hydrator::float($data, 'strokeCadence'),
            averageStrokeDistance: Hydrator::float($data, 'averageStrokeDistance'),
            averageStrokeCadence: Hydrator::float($data, 'averageStrokeCadence'),
            maxStrokeCadence: Hydrator::float($data, 'maxStrokeCadence'),
            riderPosition: Hydrator::int($data, 'riderPosition'),
            startTimeGMTDoubleValue: Hydrator::float($data, 'startTimeGMTDoubleValue'),
            totalExerciseReps: Hydrator::int($data, 'totalExerciseReps'),
            totalReps: Hydrator::int($data, 'totalReps'),
            totalSets: Hydrator::int($data, 'totalSets'),
            activeSets: Hydrator::int($data, 'activeSets'),
            maxLapRepCount: Hydrator::int($data, 'maxLapRepCount'),
            maxDepth: Hydrator::float($data, 'maxDepth'),
            averageDepth: Hydrator::float($data, 'averageDepth'),
            surfaceInterval: Hydrator::float($data, 'surfaceInterval'),
            startCns: Hydrator::float($data, 'startCns'),
            endCns: Hydrator::float($data, 'endCns'),
            startN2: Hydrator::float($data, 'startN2'),
            endN2: Hydrator::float($data, 'endN2'),
            bottomTime: Hydrator::float($data, 'bottomTime'),
            maxBottomTime: Hydrator::float($data, 'maxBottomTime'),
            diveAlert: Hydrator::string($data, 'diveAlert'),
            endLatitude: Hydrator::float($data, 'endLatitude'),
            endLongitude: Hydrator::float($data, 'endLongitude'),
            isDecoDive: Hydrator::bool($data, 'isDecoDive'),
            floorsClimbed: Hydrator::float($data, 'floorsClimbed'),
            floorsDescended: Hydrator::float($data, 'floorsDescended'),
            avgVerticalSpeed: Hydrator::float($data, 'avgVerticalSpeed'),
            maxVerticalSpeed: Hydrator::float($data, 'maxVerticalSpeed'),
            perceivedWorkoutEffort: Hydrator::int($data, 'perceivedWorkoutEffort'),
            flow: Hydrator::float($data, 'flow'),
            grit: Hydrator::float($data, 'grit'),
            jumpCount: Hydrator::int($data, 'jumpCount'),
            caloriesEstimated: Hydrator::float($data, 'caloriesEstimated'),
            caloriesConsumed: Hydrator::float($data, 'caloriesConsumed'),
            waterEstimated: Hydrator::float($data, 'waterEstimated'),
            waterConsumed: Hydrator::float($data, 'waterConsumed'),
            minRespirationRate: Hydrator::float($data, 'minRespirationRate'),
            maxRespirationRate: Hydrator::float($data, 'maxRespirationRate'),
            avgRespirationRate: Hydrator::float($data, 'avgRespirationRate'),
            trainingEffectLabel: Hydrator::string($data, 'trainingEffectLabel'),
            activityTrainingLoad: Hydrator::float($data, 'activityTrainingLoad'),
            avgFlow: Hydrator::float($data, 'avgFlow'),
            avgGrit: Hydrator::float($data, 'avgGrit'),
            minActivityLapDuration: Hydrator::float($data, 'minActivityLapDuration'),
            startStress: Hydrator::float($data, 'startStress'),
            endStress: Hydrator::float($data, 'endStress'),
            differenceStress: Hydrator::float($data, 'differenceStress'),
            directWorkoutFeel: Hydrator::int($data, 'directWorkoutFeel'),
            directWorkoutRpe: Hydrator::int($data, 'directWorkoutRpe'),
            directWorkoutComplianceScore: Hydrator::int($data, 'directWorkoutComplianceScore'),
            targetDuration: Hydrator::float($data, 'targetDuration'),
            targetDistance: Hydrator::float($data, 'targetDistance'),
            targetAverageSpeed: Hydrator::float($data, 'targetAverageSpeed'),
            moderateIntensityMinutes: Hydrator::int($data, 'moderateIntensityMinutes'),
            vigorousIntensityMinutes: Hydrator::int($data, 'vigorousIntensityMinutes'),
            steps: Hydrator::int($data, 'steps'),
            avgStress: Hydrator::float($data, 'avgStress'),
            maxStress: Hydrator::float($data, 'maxStress'),
            recoveryHeartRate: Hydrator::int($data, 'recoveryHeartRate'),
            beginPotentialStamina: Hydrator::float($data, 'beginPotentialStamina'),
            endPotentialStamina: Hydrator::float($data, 'endPotentialStamina'),
            minAvailableStamina: Hydrator::float($data, 'minAvailableStamina'),
            gainSolarActivityTime: Hydrator::float($data, 'gainSolarActivityTime'),
            avgSolarChargePercent: Hydrator::float($data, 'avgSolarChargePercent'),
            avgEbikeAssistLevelPercent: Hydrator::float($data, 'avgEbikeAssistLevelPercent'),
            avgGradeAdjustedSpeed: Hydrator::float($data, 'avgGradeAdjustedSpeed'),
            avgWheelchairCadence: Hydrator::float($data, 'avgWheelchairCadence'),
            maxWheelchairCadence: Hydrator::float($data, 'maxWheelchairCadence'),
            avgJumpRopeCadence: Hydrator::float($data, 'avgJumpRopeCadence'),
            maxJumpRopeCadence: Hydrator::float($data, 'maxJumpRopeCadence'),
            avgElapsedDurationVerticalSpeed: Hydrator::float($data, 'avgElapsedDurationVerticalSpeed'),
            surfaceTypeUnpavedPercentage: Hydrator::float($data, 'surfaceTypeUnpavedPercentage'),
            differenceBodyBattery: Hydrator::int($data, 'differenceBodyBattery'),
            beginPackWeight: Hydrator::float($data, 'beginPackWeight'),
            impactLoad: Hydrator::float($data, 'impactLoad'),
            stepSpeedLoss: Hydrator::float($data, 'stepSpeedLoss'),
            stepSpeedLossPercent: Hydrator::float($data, 'stepSpeedLossPercent'),
            diveCount: Hydrator::int($data, 'diveCount'),
            longestPoolApneaInterval: Hydrator::float($data, 'longestPoolApneaInterval'),
            avgForce: Hydrator::float($data, 'avgForce'),
            maxForce: Hydrator::float($data, 'maxForce'),
            normalizedForce: Hydrator::float($data, 'normalizedForce'),
            poolApneaBreathHoldDuration: Hydrator::float($data, 'poolApneaBreathHoldDuration'),
            avgSpo2: Hydrator::int($data, 'avgSpo2'),
            minSpo2: Hydrator::int($data, 'minSpo2'),
            maxSpo2: Hydrator::int($data, 'maxSpo2'),
            carbonOffset: Hydrator::float($data, 'carbonOffset'),
            packWeightCalories: Hydrator::int($data, 'packWeightCalories'),
            messageIndex: Hydrator::int($data, 'messageIndex'),
            splitType: Hydrator::string($data, 'splitType'),
            noOfSplits: Hydrator::int($data, 'noOfSplits'),
            averagePowerTarget: Hydrator::float($data, 'averagePowerTarget'),
            numFalls: Hydrator::int($data, 'numFalls'),
            numClimbSends: Hydrator::int($data, 'numClimbSends'),
            numClimbsAttempted: Hydrator::int($data, 'numClimbsAttempted'),
            numClimbsCompleted: Hydrator::int($data, 'numClimbsCompleted'),
            maxElevationGain: Hydrator::float($data, 'maxElevationGain'),
            averageElevationGain: Hydrator::float($data, 'averageElevationGain'),
            maxDistance: Hydrator::int($data, 'maxDistance'),
            maxDistanceWithPrecision: Hydrator::float($data, 'maxDistanceWithPrecision'),
            maxGradeValue: Hydrator::object($data, 'maxGradeValue', GradeValue::fromArray(...)),
            mode: Hydrator::string($data, 'mode'),
            gamesWon: Hydrator::int($data, 'gamesWon'),
            swimStraightnessScore: Hydrator::int($data, 'swimStraightnessScore'),
            swimStraightnessExtraDistance: Hydrator::float($data, 'swimStraightnessExtraDistance'),
            weightedMeanBestFiveMaxSpeedOverTenSeconds: Hydrator::float($data, 'weightedMeanBestFiveMaxSpeedOverTenSeconds'),
            maxPisteDifficulty: Hydrator::string($data, 'maxPisteDifficulty'),
            avgReactionTime: Hydrator::float($data, 'avgReactionTime'),
            minReactionTime: Hydrator::float($data, 'minReactionTime'),
            avgStepFrequency: Hydrator::float($data, 'avgStepFrequency'),
            maxStepFrequency: Hydrator::float($data, 'maxStepFrequency'),
            gctAirTimeRatio: Hydrator::float($data, 'gctAirTimeRatio'),
            maxAcceleration: Hydrator::float($data, 'maxAcceleration'),
            avgMaxAcceleration: Hydrator::float($data, 'avgMaxAcceleration'),
            avgMaxSpeed: Hydrator::float($data, 'avgMaxSpeed'),
            minStanceTime: Hydrator::float($data, 'minStanceTime'),
            avgStanceTime: Hydrator::float($data, 'avgStanceTime'),
            avgStanceTimePercent: Hydrator::float($data, 'avgStanceTimePercent'),
            avgStepLength: Hydrator::float($data, 'avgStepLength'),
            maxStepLength: Hydrator::float($data, 'maxStepLength'),
            avgDistanceToMaxSpeed: Hydrator::float($data, 'avgDistanceToMaxSpeed'),
            avgPackWeight: Hydrator::int($data, 'avgPackWeight'),
            maxPackWeight: Hydrator::int($data, 'maxPackWeight'),
            maxDuration: Hydrator::float($data, 'maxDuration'),
            decoDive: Hydrator::bool($data, 'decoDive'),
        );
    }
}
