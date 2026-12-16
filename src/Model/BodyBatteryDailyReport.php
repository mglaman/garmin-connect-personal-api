<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The BodyBatteryDailyReportDTO schema.
 *
 * Generated from the BodyBatteryDailyReportDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BodyBatteryDailyReport
{
    public function __construct(
        /**
         * Calendar date this Body Battery report is for.
         *
         * Format: date.
         *
         * @var string|null
         */
        public ?string $date = null,
        /**
         * Amount of Body Battery charged during the day, on the 0-100 Body
         * Battery scale.
         *
         * @var int|null
         */
        public ?int $charged = null,
        /**
         * Amount of Body Battery drained during the day, on the 0-100 Body
         * Battery scale.
         *
         * @var int|null
         */
        public ?int $drained = null,
        /**
         * Start of the reporting window, in UTC
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $startTimestampGMT = null,
        /**
         * End of the reporting window, in UTC.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $endTimestampGMT = null,
        /**
         * Start of the reporting window, in the user's local timezone.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $startTimestampLocal = null,
        /**
         * End of the reporting window, in the user's local timezone.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $endTimestampLocal = null,
        /**
         * Raw Body Battery readings for the day.
         *
         * @var list<list<mixed>>|null
         */
        public ?array $bodyBatteryValuesArray = null,
        /**
         * Column descriptors (index + key) describing the layout of each row
         * in bodyBatteryValuesArray.
         *
         * @var list<BodyBatteryValueDescriptor>|null
         */
        public ?array $bodyBatteryValueDescriptorDTOList = null,
        /**
         * @var BodyBatteryDynamicFeedbackEvent|null
         */
        public ?BodyBatteryDynamicFeedbackEvent $bodyBatteryDynamicFeedbackEvent = null,
        /**
         * List of factors that had an impact on Body Battery during the day.
         *
         * @var list<BodyBatteryActivityEvent>|null
         */
        public ?array $bodyBatteryActivityEvent = null,
        /**
         * @var BodyBatteryDynamicFeedbackEvent|null
         */
        public ?BodyBatteryDynamicFeedbackEvent $endOfDayBodyBatteryDynamicFeedbackEvent = null,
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
            date: Hydrator::string($data, 'date'),
            charged: Hydrator::int($data, 'charged'),
            drained: Hydrator::int($data, 'drained'),
            startTimestampGMT: Hydrator::string($data, 'startTimestampGMT'),
            endTimestampGMT: Hydrator::string($data, 'endTimestampGMT'),
            startTimestampLocal: Hydrator::string($data, 'startTimestampLocal'),
            endTimestampLocal: Hydrator::string($data, 'endTimestampLocal'),
            bodyBatteryValuesArray: Hydrator::rows($data, 'bodyBatteryValuesArray'),
            bodyBatteryValueDescriptorDTOList: Hydrator::list($data, 'bodyBatteryValueDescriptorDTOList', BodyBatteryValueDescriptor::fromArray(...)),
            bodyBatteryDynamicFeedbackEvent: Hydrator::object($data, 'bodyBatteryDynamicFeedbackEvent', BodyBatteryDynamicFeedbackEvent::fromArray(...)),
            bodyBatteryActivityEvent: Hydrator::list($data, 'bodyBatteryActivityEvent', BodyBatteryActivityEvent::fromArray(...)),
            endOfDayBodyBatteryDynamicFeedbackEvent: Hydrator::object($data, 'endOfDayBodyBatteryDynamicFeedbackEvent', BodyBatteryDynamicFeedbackEvent::fromArray(...)),
        );
    }
}
