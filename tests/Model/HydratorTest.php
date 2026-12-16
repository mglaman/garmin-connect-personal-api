<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Tests\Model;

use Mglaman\GarminConnectPersonalApi\Model\ActivitySummary;
use Mglaman\GarminConnectPersonalApi\Model\DailySleep;
use Mglaman\GarminConnectPersonalApi\Model\Hydrator;
use Mglaman\GarminConnectPersonalApi\Model\MultiValueWellnessChartItem;
use Mglaman\GarminConnectPersonalApi\Model\SensorInfo;
use Mglaman\GarminConnectPersonalApi\Model\SleepScoreItem;
use Mglaman\GarminConnectPersonalApi\Model\SummarizedActivity;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Hydrator::class)]
#[CoversClass(SummarizedActivity::class)]
#[CoversClass(ActivitySummary::class)]
#[CoversClass(DailySleep::class)]
#[CoversClass(MultiValueWellnessChartItem::class)]
final class HydratorTest extends TestCase
{
    public function testReadsScalarsAndNestedModels(): void
    {
        $activity = SummarizedActivity::fromArray([
            'activityId' => 21234567890,
            'activityName' => 'Kenosha - Base',
            'startTimeLocal' => '2026-11-04 08:10:01',
            'distance' => 10779,
            'averageHR' => 141.0,
            'activityType' => ['typeKey' => 'running', 'typeId' => 1, 'parentTypeId' => 17],
            'summarizedExerciseSets' => [
                ['category' => 'SQUAT', 'subCategory' => 'GOBLET_SQUAT', 'sets' => 3],
                'not an object',
            ],
            'notInTheDocument' => true,
        ]);

        self::assertSame(21234567890, $activity->activityId);
        self::assertSame('Kenosha - Base', $activity->activityName);
        self::assertSame(10779.0, $activity->distance, 'A whole number reads as a float.');
        self::assertSame(141.0, $activity->averageHR);
        self::assertSame('running', $activity->activityType?->typeKey);
        self::assertSame(17, $activity->activityType->parentTypeId);
        self::assertCount(1, $activity->summarizedExerciseSets ?? [], 'Items that are not objects are skipped.');
        self::assertSame('GOBLET_SQUAT', $activity->summarizedExerciseSets[0]->subCategory ?? null);
        self::assertNull($activity->movingDuration, 'A missing value is null.');
    }

    public function testReadsAValueOfTheWrongTypeAsNull(): void
    {
        $activity = SummarizedActivity::fromArray([
            'activityId' => '21234567890',
            'activityName' => 42,
            'distance' => 'far',
            'activityType' => 'running',
            'summarizedExerciseSets' => 'none',
        ]);

        self::assertNull($activity->activityId);
        self::assertNull($activity->activityName);
        self::assertNull($activity->distance);
        self::assertNull($activity->activityType);
        self::assertNull($activity->summarizedExerciseSets);
    }

    public function testRoundsAFloatWhereAnIntIsDocumented(): void
    {
        self::assertSame(42, Hydrator::int(['value' => 42.0], 'value'));
        self::assertSame(43, Hydrator::int(['value' => 42.5], 'value'));
        self::assertNull(Hydrator::int(['value' => INF], 'value'));
    }

    public function testReadsSleepTimestampsAsMilliseconds(): void
    {
        // Garmin's document says these are date-time strings. They're numbers.
        $sleep = DailySleep::fromArray([
            'calendarDate' => '2026-12-01',
            'sleepEndTimestampGMT' => 1796108400000,
            'sleepScores' => [
                'overall' => ['value' => 82, 'qualifierKey' => 'GOOD'],
            ],
        ]);

        self::assertSame(1796108400000, $sleep->sleepEndTimestampGMT);
        self::assertInstanceOf(SleepScoreItem::class, $sleep->sleepScores['overall'] ?? null);
        self::assertSame(82, $sleep->sleepScores['overall']->value);
    }

    public function testReadsMapsOfNumbers(): void
    {
        $stress = MultiValueWellnessChartItem::fromArray([
            'values' => ['overallStressLevel' => 31, 'highStressDuration' => 1800.0, 'label' => 'high'],
        ]);

        self::assertSame(['overallStressLevel' => 31.0, 'highStressDuration' => 1800.0], $stress->values);
    }

    public function testReadsSensorsFromActivityDetails(): void
    {
        $details = ActivitySummary::fromArray([
            'activityId' => 1,
            'metadataDTO' => [
                'sensors' => [
                    ['manufacturer' => 'GARMIN', 'fitProductNumber' => 4607, 'bleDeviceType' => 'HEART_RATE'],
                ],
            ],
        ]);

        $sensors = $details->metadataDTO->sensors ?? [];
        self::assertContainsOnlyInstancesOf(SensorInfo::class, $sensors);
        self::assertSame(4607, $sensors[0]->fitProductNumber ?? null);
    }
}
