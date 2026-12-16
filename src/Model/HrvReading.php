<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The HrvReadingDTO schema.
 *
 * Generated from the HrvReadingDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HrvReading
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $hrvValue = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $readingTimeGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $readingTimeLocal = null,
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
            hrvValue: Hydrator::int($data, 'hrvValue'),
            readingTimeGMT: Hydrator::string($data, 'readingTimeGMT'),
            readingTimeLocal: Hydrator::string($data, 'readingTimeLocal'),
        );
    }
}
