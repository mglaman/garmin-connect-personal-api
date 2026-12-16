<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The BodyBatteryActivityEventV2DTO schema.
 *
 * Generated from the BodyBatteryActivityEventV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BodyBatteryActivityEventV2
{
    public function __construct(
        /**
         * @var string|null
         */
        public ?string $eventType = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $eventStartTimeGmt = null,
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $eventStartTimeLocal = null,
        /**
         * @var int|null
         */
        public ?int $bodyBatteryImpact = null,
        /**
         * @var string|null
         */
        public ?string $feedbackType = null,
        /**
         * @var string|null
         */
        public ?string $shortFeedback = null,
        /**
         * @var int|null
         */
        public ?int $deviceId = null,
        /**
         * @var string|null
         */
        public ?string $activityName = null,
        /**
         * @var string|null
         */
        public ?string $activityType = null,
        /**
         * @var int|null
         */
        public ?int $activityId = null,
        /**
         * Example: 3600000.
         *
         * @var int|null
         */
        public ?int $durationInMillis = null,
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
            eventStartTimeLocal: Hydrator::string($data, 'eventStartTimeLocal'),
            bodyBatteryImpact: Hydrator::int($data, 'bodyBatteryImpact'),
            feedbackType: Hydrator::string($data, 'feedbackType'),
            shortFeedback: Hydrator::string($data, 'shortFeedback'),
            deviceId: Hydrator::int($data, 'deviceId'),
            activityName: Hydrator::string($data, 'activityName'),
            activityType: Hydrator::string($data, 'activityType'),
            activityId: Hydrator::int($data, 'activityId'),
            durationInMillis: Hydrator::int($data, 'durationInMillis'),
        );
    }
}
