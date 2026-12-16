<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about body battery. All values are given on a
 * scale 5 to 100. The term "endOfDay" in this object refers to the
 * last value before the user's sleep period; in other words, the value
 * at the end of their "waking day", not the "calendar day".
 *
 * Generated from the BodyBatteryV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BodyBatteryV2
{
    public function __construct(
        /**
         * Minimum Body Battery value for the day.
         *
         * Example: 10.
         *
         * @var int|null
         */
        public ?int $minValue = null,
        /**
         * Maximum Body Battery value for the day.
         *
         * Example: 85.
         *
         * @var int|null
         */
        public ?int $maxValue = null,
        /**
         * Increase in Body Battery over the day.
         *
         * Example: 80.
         *
         * @var int|null
         */
        public ?int $chargedValue = null,
        /**
         * Decrease in Body Battery over the day.
         *
         * Example: 20.
         *
         * @var int|null
         */
        public ?int $drainedValue = null,
        /**
         * Latest Body Battery value.
         *
         * Example: 60.
         *
         * @var int|null
         */
        public ?int $latestValue = null,
        /**
         * Latest Body Battery value prior to sleep.
         *
         * Example: 20.
         *
         * @var int|null
         */
        public ?int $endOfDayValue = null,
        /**
         * The Body Battery feature version for the user's device.
         *
         * Example: '2.0'.
         *
         * @var string|null
         */
        public ?string $featureVersion = null,
        /**
         * @var BodyBatteryDynamicFeedbackEvent|null
         */
        public ?BodyBatteryDynamicFeedbackEvent $dynamicFeedbackEvent = null,
        /**
         * @var BodyBatteryDynamicFeedbackEvent|null
         */
        public ?BodyBatteryDynamicFeedbackEvent $endOfDayDynamicFeedbackEvent = null,
        /**
         * @var list<BodyBatteryActivityEventV2>|null
         */
        public ?array $activityEvents = null,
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
            minValue: Hydrator::int($data, 'minValue'),
            maxValue: Hydrator::int($data, 'maxValue'),
            chargedValue: Hydrator::int($data, 'chargedValue'),
            drainedValue: Hydrator::int($data, 'drainedValue'),
            latestValue: Hydrator::int($data, 'latestValue'),
            endOfDayValue: Hydrator::int($data, 'endOfDayValue'),
            featureVersion: Hydrator::string($data, 'featureVersion'),
            dynamicFeedbackEvent: Hydrator::object($data, 'dynamicFeedbackEvent', BodyBatteryDynamicFeedbackEvent::fromArray(...)),
            endOfDayDynamicFeedbackEvent: Hydrator::object($data, 'endOfDayDynamicFeedbackEvent', BodyBatteryDynamicFeedbackEvent::fromArray(...)),
            activityEvents: Hydrator::list($data, 'activityEvents', BodyBatteryActivityEventV2::fromArray(...)),
        );
    }
}
