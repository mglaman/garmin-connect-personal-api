<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The HeartRateValueDescriptorDTO schema.
 *
 * Generated from the HeartRateValueDescriptorDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HeartRateValueDescriptor
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $index = null,
        /**
         * Name of the column described: timestamp or heartrate.
         *
         * @var string|null
         */
        public ?string $key = null,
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
            index: Hydrator::int($data, 'index'),
            key: Hydrator::string($data, 'key'),
        );
    }
}
