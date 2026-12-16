<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The BodyBatteryActivityEventDTO schema.
 *
 * Generated from the BodyBatteryActivityEventDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BodyBatteryActivityEvent
{
    public function __construct(
        /**
         * The type of Body Battery event - 'ACTIVITY', 'SLEEP', 'STRESS',
         * 'RECOVERY', or 'NAP'.
         *
         * @var string|null
         */
        public ?string $eventType = null,
        /**
         * Start time of the event, in UTC.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $eventStartTimeGmt = null,
        /**
         * Timezone offset from UTC, in ms.
         *
         * @var int|null
         */
        public ?int $timezoneOffset = null,
        /**
         * @var int|null
         */
        public ?int $durationInMilliseconds = null,
        /**
         * @var int|null
         */
        public ?int $bodyBatteryImpact = null,
        /**
         * Type of feedback/insight associated with this event.
         *
         * @var string|null
         */
        public ?string $feedbackType = null,
        /**
         * @var string|null
         */
        public ?string $shortFeedback = null,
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
            eventType: Hydrator::string($data, 'eventType'),
            eventStartTimeGmt: Hydrator::string($data, 'eventStartTimeGmt'),
            timezoneOffset: Hydrator::int($data, 'timezoneOffset'),
            durationInMilliseconds: Hydrator::int($data, 'durationInMilliseconds'),
            bodyBatteryImpact: Hydrator::int($data, 'bodyBatteryImpact'),
            feedbackType: Hydrator::string($data, 'feedbackType'),
            shortFeedback: Hydrator::string($data, 'shortFeedback'),
        );
    }
}
