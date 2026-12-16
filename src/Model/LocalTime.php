<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The ending time of the period this meal occupies every day. Some
 * meals might not have set time periods, so this value may be null. If
 * set, the value must be in 24h format and should only include hours
 * and minutes and have no date component. If any time unit smaller
 * than minutes is included, it will be truncated.
 *
 * Generated from the LocalTime schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class LocalTime
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $hour = null,
        /**
         * @var int|null
         */
        public ?int $minute = null,
        /**
         * @var int|null
         */
        public ?int $nano = null,
        /**
         * @var int|null
         */
        public ?int $second = null,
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
            hour: Hydrator::int($data, 'hour'),
            minute: Hydrator::int($data, 'minute'),
            nano: Hydrator::int($data, 'nano'),
            second: Hydrator::int($data, 'second'),
        );
    }
}
