<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The MaxMetDTO schema.
 *
 * Generated from the MaxMetDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MaxMet
{
    public function __construct(
        /**
         * @var VO2Max|null
         */
        public ?VO2Max $generic = null,
        /**
         * @var VO2Max|null
         */
        public ?VO2Max $cycling = null,
        /**
         * @var VO2Max|null
         */
        public ?VO2Max $rowing = null,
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
            generic: Hydrator::object($data, 'generic', VO2Max::fromArray(...)),
            cycling: Hydrator::object($data, 'cycling', VO2Max::fromArray(...)),
            rowing: Hydrator::object($data, 'rowing', VO2Max::fromArray(...)),
        );
    }
}
