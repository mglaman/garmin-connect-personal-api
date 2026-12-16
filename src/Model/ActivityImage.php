<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The ActivityImageDTO schema.
 *
 * Generated from the ActivityImageDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ActivityImage
{
    public function __construct(
        /**
         * @var string|null
         */
        public ?string $url = null,
        /**
         * @var string|null
         */
        public ?string $smallUrl = null,
        /**
         * @var string|null
         */
        public ?string $mediumUrl = null,
        /**
         * Image url will not be accessible after the expiration time. Null if
         * image url will not expire
         *
         * @var int|null
         */
        public ?int $expirationTimestamp = null,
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
            url: Hydrator::string($data, 'url'),
            smallUrl: Hydrator::string($data, 'smallUrl'),
            mediumUrl: Hydrator::string($data, 'mediumUrl'),
            expirationTimestamp: Hydrator::int($data, 'expirationTimestamp'),
        );
    }
}
