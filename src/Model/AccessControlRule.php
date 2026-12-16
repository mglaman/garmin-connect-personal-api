<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Privacy settings controlling who can access the activity
 *
 * Generated from the AccessControlRuleDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class AccessControlRule
{
    public function __construct(
        /**
         * Identifier of the activity's privacy setting
         *
         * @var int|null
         */
        public ?int $typeId = null,
        /**
         * Key identifying the activity's privacy setting, such as public,
         * private, subscribers, or groups
         *
         * Example: 'private'.
         *
         * @var string|null
         */
        public ?string $typeKey = null,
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
            typeId: Hydrator::int($data, 'typeId'),
            typeKey: Hydrator::string($data, 'typeKey'),
        );
    }
}
