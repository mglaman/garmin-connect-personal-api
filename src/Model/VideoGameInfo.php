<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The video game info for eSport activities
 *
 * Generated from the VideoGameInfoDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class VideoGameInfo
{
    public function __construct(
        /**
         * The freeform name of the game
         *
         * @var string|null
         */
        public ?string $name = null,
        /**
         * The type of game played
         *
         * One of: GENERIC_WIN_LOSS_RESULT, GENERIC_PLACEMENT_RESULT, SANDBOX,
         * MATCH_PLAY, BATTLE_ROYALE.
         *
         * @var string|null
         */
        public ?string $type = null,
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
            name: Hydrator::string($data, 'name'),
            type: Hydrator::string($data, 'type'),
        );
    }
}
