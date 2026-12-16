<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The VO2MaxDTO schema.
 *
 * Generated from the VO2MaxDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class VO2Max
{
    public function __construct(
        /**
         * @var string|null
         */
        public ?string $calendarDate = null,
        /**
         * @var float|null
         */
        public ?float $vo2MaxPreciseValue = null,
        /**
         * @var float|null
         */
        public ?float $vo2MaxValue = null,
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
            vo2MaxPreciseValue: Hydrator::float($data, 'vo2MaxPreciseValue'),
            vo2MaxValue: Hydrator::float($data, 'vo2MaxValue'),
        );
    }
}
