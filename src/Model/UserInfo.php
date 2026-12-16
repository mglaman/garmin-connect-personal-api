<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The UserInfoDto schema.
 *
 * Generated from the UserInfoDto schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class UserInfo
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfilePk = null,
        /**
         * @var string|null
         */
        public ?string $displayname = null,
        /**
         * @var string|null
         */
        public ?string $fullname = null,
        /**
         * @var string|null
         */
        public ?string $profileImageUrlLarge = null,
        /**
         * @var string|null
         */
        public ?string $profileImageUrlMedium = null,
        /**
         * @var string|null
         */
        public ?string $profileImageUrlSmall = null,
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
            userProfilePk: Hydrator::int($data, 'userProfilePk'),
            displayname: Hydrator::string($data, 'displayname'),
            fullname: Hydrator::string($data, 'fullname'),
            profileImageUrlLarge: Hydrator::string($data, 'profileImageUrlLarge'),
            profileImageUrlMedium: Hydrator::string($data, 'profileImageUrlMedium'),
            profileImageUrlSmall: Hydrator::string($data, 'profileImageUrlSmall'),
        );
    }
}
