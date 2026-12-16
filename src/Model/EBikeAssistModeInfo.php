<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Maps an e-bike assist mode identifier to its name, as reported in an
 * assist mode information message recorded during the activity.
 *
 * Generated from the EBikeAssistModeInfoDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class EBikeAssistModeInfo
{
    public function __construct(
        /**
         * Numeric e-bike assist mode identifier. Use ebikeAssistModeName for
         * the corresponding name.
         *
         * @var int|null
         */
        public ?int $ebikeAssistMode = null,
        /**
         * E-bike assist mode name corresponding to ebikeAssistMode.
         * Illustrative names include Eco, Tour, Sport, and Turbo; actual names
         * depend on the e-bike and are not a fixed set.
         *
         * Example: 'Eco'.
         *
         * @var string|null
         */
        public ?string $ebikeAssistModeName = null,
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
            ebikeAssistMode: Hydrator::int($data, 'ebikeAssistMode'),
            ebikeAssistModeName: Hydrator::string($data, 'ebikeAssistModeName'),
        );
    }
}
