<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserDailyHydrationDTO schema.
 *
 * Generated from the UserDailyHydrationDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserDailyHydration
{
    public function __construct(
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * The amount of hydration consumed for the day, in milliliters.
         *
         * @var float|null
         */
        public ?float $valueInML = null,
        /**
         * The user's hydration goal for the day, in milliliters.
         *
         * @var float|null
         */
        public ?float $goalInML = null,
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
            valueInML: Hydrator::float($data, 'valueInML'),
            goalInML: Hydrator::float($data, 'goalInML'),
        );
    }
}
