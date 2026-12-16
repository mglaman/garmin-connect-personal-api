<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * DTO for Sleep Alignment. Also known as the Optimal Sleep Window.
 *
 * Generated from the SleepAlignmentDto schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class SleepAlignment
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userId = null,
        /**
         * Format: date.
         *
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * @var int|null
         */
        public ?int $deviceId = null,
        /**
         * Whether the device used is the user's primary wearable.
         *
         * @var bool|null
         */
        public ?bool $isPreferredActivityTracker = null,
        /**
         * Duration in minutes of the rhythm sleep window.
         *
         * @var int|null
         */
        public ?int $sleepNeedBaselineMins = null,
        /**
         * Start of the optimal sleep window, specified as signed minutes since
         * midnight
         *
         * @var int|null
         */
        public ?int $optimalSleepWindowStartMins = null,
        /**
         * End of the optimal sleep window, specified as signed minutes since
         * midnight
         *
         * @var int|null
         */
        public ?int $optimalSleepWindowEndMins = null,
        /**
         * Status Sleep Alignment feedback.
         *
         * @var string|null
         */
        public ?string $status = null,
        /**
         * Midpoint of the optimal sleep window, specified as signed minutes
         * since midnight.
         *
         * @var int|null
         */
        public ?int $optimalSleepWindowMidpointMins = null,
        /**
         * Midpoint of the last sleep window, specified as signed minutes since
         * midnight.
         *
         * @var int|null
         */
        public ?int $lastSleepMidpointMins = null,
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
            userId: Hydrator::int($data, 'userId'),
            calendarDate: Hydrator::string($data, 'calendarDate'),
            deviceId: Hydrator::int($data, 'deviceId'),
            isPreferredActivityTracker: Hydrator::bool($data, 'isPreferredActivityTracker'),
            sleepNeedBaselineMins: Hydrator::int($data, 'sleepNeedBaselineMins'),
            optimalSleepWindowStartMins: Hydrator::int($data, 'optimalSleepWindowStartMins'),
            optimalSleepWindowEndMins: Hydrator::int($data, 'optimalSleepWindowEndMins'),
            status: Hydrator::string($data, 'status'),
            optimalSleepWindowMidpointMins: Hydrator::int($data, 'optimalSleepWindowMidpointMins'),
            lastSleepMidpointMins: Hydrator::int($data, 'lastSleepMidpointMins'),
        );
    }
}
