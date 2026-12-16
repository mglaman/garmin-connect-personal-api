<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Represents a cycle that overlaps with another tracked cycle.
 *
 * Generated from the OverlapCycle schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class OverlapCycle
{
    public function __construct(
        /**
         * The length of the menstrual period for this overlapping cycle.
         *
         * @var int|null
         */
        public ?int $periodLength = null,
        /**
         * @var ConnectDate|null
         */
        public ?ConnectDate $startDate = null,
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
            periodLength: Hydrator::int($data, 'periodLength'),
            startDate: Hydrator::object($data, 'startDate', ConnectDate::fromArray(...)),
        );
    }
}
