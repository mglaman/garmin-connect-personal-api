<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about movement (i.e.: steps, wheelchair pushes,
 * and floors ascended/descended). Fractional `value`s for floors
 * ascended/descended are resolved by flooring to the nearest lower
 * integer.
 *
 * Generated from the MovementV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MovementV2
{
    public function __construct(
        /**
         * @var MovementValueV2|null
         */
        public ?MovementValueV2 $steps = null,
        /**
         * @var MovementValueV2|null
         */
        public ?MovementValueV2 $pushes = null,
        /**
         * @var MovementValueV2|null
         */
        public ?MovementValueV2 $floorsAscended = null,
        /**
         * @var MovementValueV2|null
         */
        public ?MovementValueV2 $floorsDescended = null,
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
            steps: Hydrator::object($data, 'steps', MovementValueV2::fromArray(...)),
            pushes: Hydrator::object($data, 'pushes', MovementValueV2::fromArray(...)),
            floorsAscended: Hydrator::object($data, 'floorsAscended', MovementValueV2::fromArray(...)),
            floorsDescended: Hydrator::object($data, 'floorsDescended', MovementValueV2::fromArray(...)),
        );
    }
}
