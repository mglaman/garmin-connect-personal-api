<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Tests\Exercise;

use Mglaman\GarminConnectPersonalApi\Exercise\ExerciseNames;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[CoversClass(ExerciseNames::class)]
final class ExerciseNamesTest extends TestCase
{
    // Garmin Connect writes PULLOVER as one word, like the FIT SDK.
    #[TestWith([30, 12, 'TRICEPS_EXTENSION/LYING_DUMBBELL_PULLOVER_TO_EXTENSION'])]
    #[TestWith([11, 1, 'HIP_STABILITY/DEAD_BUG'])]
    #[TestWith([19, null, 'PLANK'])]
    #[TestWith([19, 60000, null])]
    #[TestWith([60000, 1, null])]
    public function testKey(int $category, ?int $exercise, ?string $key): void
    {
        self::assertSame($key, ExerciseNames::key($category, $exercise));
    }
}
