<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UnitFormatDTO schema.
 *
 * Generated from the UnitFormatDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UnitFormat
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $formatId = null,
        /**
         * @var string|null
         */
        public ?string $formatKey = null,
        /**
         * @var int|null
         */
        public ?int $minFraction = null,
        /**
         * @var int|null
         */
        public ?int $maxFraction = null,
        /**
         * @var bool|null
         */
        public ?bool $groupingUsed = null,
        /**
         * @var string|null
         */
        public ?string $displayFormat = null,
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
            formatId: Hydrator::int($data, 'formatId'),
            formatKey: Hydrator::string($data, 'formatKey'),
            minFraction: Hydrator::int($data, 'minFraction'),
            maxFraction: Hydrator::int($data, 'maxFraction'),
            groupingUsed: Hydrator::bool($data, 'groupingUsed'),
            displayFormat: Hydrator::string($data, 'displayFormat'),
        );
    }
}
