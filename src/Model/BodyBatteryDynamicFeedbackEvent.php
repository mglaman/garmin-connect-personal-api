<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The BodyBatteryDynamicFeedbackEventDTO schema.
 *
 * Generated from the BodyBatteryDynamicFeedbackEventDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BodyBatteryDynamicFeedbackEvent
{
    public function __construct(
        /**
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $eventTimestampGmt = null,
        /**
         * Body Battery level (0-100).
         *
         * @var string|null
         */
        public ?string $bodyBatteryLevel = null,
        /**
         * @var string|null
         */
        public ?string $feedbackShortType = null,
        /**
         * @var string|null
         */
        public ?string $feedbackLongType = null,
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
            eventTimestampGmt: Hydrator::string($data, 'eventTimestampGmt'),
            bodyBatteryLevel: Hydrator::string($data, 'bodyBatteryLevel'),
            feedbackShortType: Hydrator::string($data, 'feedbackShortType'),
            feedbackLongType: Hydrator::string($data, 'feedbackLongType'),
        );
    }
}
