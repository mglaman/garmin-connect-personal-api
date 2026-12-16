<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The DayOfWeekDTO schema.
 *
 * Generated from the DayOfWeekDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DayOfWeek
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $dayId = null,
        /**
         * The name of the day of the week.
         *
         * Example: 'monday, tuesday, wednesday, thursday, friday, saturday,
         * sunday'.
         *
         * @var string|null
         */
        public ?string $dayName = null,
        /**
         * @var int|null
         */
        public ?int $sortOrder = null,
        /**
         * Indicates whether the day is the first day of the week.
         *
         * @var bool|null
         */
        public ?bool $isPossibleFirstDay = null,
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
            dayId: Hydrator::int($data, 'dayId'),
            dayName: Hydrator::string($data, 'dayName'),
            sortOrder: Hydrator::int($data, 'sortOrder'),
            isPossibleFirstDay: Hydrator::bool($data, 'isPossibleFirstDay'),
        );
    }
}
