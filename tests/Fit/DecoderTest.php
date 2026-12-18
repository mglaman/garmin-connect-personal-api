<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Tests\Fit;

use Mglaman\GarminConnectPersonalApi\Fit\Decoder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Decoder::class)]
final class DecoderTest extends TestCase
{
    public function testReadsTheMessagesAskedFor(): void
    {
        $fit = (new FitFileBuilder())
            // A file_id message, which isn't asked for.
            ->define(0, 0, [0 => 0x00, 4 => 0x86])
            ->data(0, [4, 1165411960])
            ->define(1, Decoder::LAP, [254 => 0x84, 9 => 0x86, 79 => 0x84, 15 => 0x02])
            ->data(1, [0, 160934, 2902, 128])
            ->data(1, [1, 160934, 2926, 136])
            ->build();

        self::assertSame([
            Decoder::LAP => [
                [254 => 0, 9 => 160934, 79 => 2902, 15 => 128],
                [254 => 1, 9 => 160934, 79 => 2926, 15 => 136],
            ],
            Decoder::RECORD => [],
        ], Decoder::decode($fit, [Decoder::LAP, Decoder::RECORD]));
    }

    public function testLeavesOutFieldsWithNoValue(): void
    {
        // A run without a chest strap has no ground contact time balance, which
        // the device writes as all ones.
        $fit = (new FitFileBuilder())
            ->define(0, Decoder::LAP, [119 => 0x84, 15 => 0x02, 2 => 0x8C])
            ->data(0, [0xFFFF, 0xFF, 0])
            ->build();

        self::assertSame([[]], Decoder::decode($fit, [Decoder::LAP])[Decoder::LAP]);
    }

    public function testSkipsDeveloperFields(): void
    {
        $fit = (new FitFileBuilder())
            ->define(0, Decoder::RECORD, [3 => 0x02], 3)
            ->data(0, [140], "\x01\x02\x03")
            ->data(0, [141], "\x01\x02\x03")
            ->build();

        self::assertSame([[3 => 140], [3 => 141]], Decoder::decode($fit, [Decoder::RECORD])[Decoder::RECORD]);
    }

    public function testReadsBigEndianMessages(): void
    {
        $fit = (new FitFileBuilder())
            ->bigEndian(0, Decoder::LAP, [79, 119], [2902, 4774])
            ->build();

        self::assertSame([[79 => 2902, 119 => 4774]], Decoder::decode($fit, [Decoder::LAP])[Decoder::LAP]);
    }

    public function testReadsArraysWhenAsked(): void
    {
        // Two sets, of an exercise and of one whose name isn't known, and a
        // rest, which has no exercise.
        $fit = (new FitFileBuilder())
            ->arrays(0, Decoder::SET, [3 => [12], 7 => [23, 23, 23], 8 => [24, 24, 24]])
            ->arrays(0, Decoder::SET, [3 => [8], 7 => [23, 0xFFFF], 8 => [0xFFFF, 0xFFFF]])
            ->arrays(0, Decoder::SET, [3 => [0xFFFF], 7 => [0xFFFF, 0xFFFF], 8 => [0xFFFF, 0xFFFF]])
            ->build();

        self::assertSame([
            [3 => 12, 7 => [23, 23, 23], 8 => [24, 24, 24]],
            [3 => 8, 7 => [23, null]],
            [],
        ], Decoder::decodeWithArrays($fit, [Decoder::SET])[Decoder::SET]);
        self::assertSame([[3 => 12], [3 => 8], []], Decoder::decode($fit, [Decoder::SET])[Decoder::SET]);
    }

    public function testFillsInCompressedTimestamps(): void
    {
        $fit = (new FitFileBuilder())
            ->define(0, Decoder::RECORD, [253 => 0x86, 3 => 0x02])
            // 1000 is 0b1111101000, so its low five bits are 8.
            ->data(0, [1000, 120])
            ->define(1, Decoder::RECORD, [3 => 0x02])
            ->compressed(1, 10, [121])
            // Five bits roll over at 32, so 2 after 10 is 24 seconds later.
            ->compressed(1, 2, [122])
            ->build();

        self::assertSame([
            [253 => 1000, 3 => 120],
            [3 => 121, 253 => 1002],
            [3 => 122, 253 => 1026],
        ], Decoder::decode($fit, [Decoder::RECORD])[Decoder::RECORD]);
    }

    public function testRejectsWhatIsNotFit(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('This is not a FIT file.');
        Decoder::decode('PK not a fit file', [Decoder::LAP]);
    }

    public function testRejectsFileThatEndsEarly(): void
    {
        $fit = (new FitFileBuilder())
            ->define(0, Decoder::LAP, [9 => 0x86])
            ->data(0, [160934])
            ->build();
        // Claim one more byte of data than the file has, and drop the CRC.
        $fit = substr_replace(substr($fit, 0, -3), pack('V', strlen($fit) - 12 - 2), 4, 4);

        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('The FIT file ends in the middle of a message.');
        Decoder::decode($fit, [Decoder::LAP]);
    }
}
