<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Completion target and personalized goal associated with the
 * activity's linked calendar event. Each value is paired with a unit
 * type indicating distance or time. For multisport events, these
 * values may describe an individual leg or transition.
 *
 * Generated from the CalendarEventInfoDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class CalendarEventInfo
{
    public function __construct(
        /**
         * Completion target for the linked calendar event, in meters when
         * completionTargetUnitType is distance or seconds when it is time.
         *
         * @var float|null
         */
        public ?float $completionTargetValue = null,
        /**
         * Type of completion target: distance indicates completionTargetValue
         * is in meters; time indicates it is in seconds.
         *
         * One of: distance, time.
         *
         * @var string|null
         */
        public ?string $completionTargetUnitType = null,
        /**
         * User entered goal for the linked calendar event, in meters when
         * customGoalUnitType is distance or seconds when it is time.
         *
         * @var float|null
         */
        public ?float $customGoalValue = null,
        /**
         * Type of user entered goal: distance indicates customGoalValue is in
         * meters; time indicates it is in seconds.
         *
         * One of: distance, time.
         *
         * @var string|null
         */
        public ?string $customGoalUnitType = null,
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
            completionTargetValue: Hydrator::float($data, 'completionTargetValue'),
            completionTargetUnitType: Hydrator::string($data, 'completionTargetUnitType'),
            customGoalValue: Hydrator::float($data, 'customGoalValue'),
            customGoalUnitType: Hydrator::string($data, 'customGoalUnitType'),
        );
    }
}
