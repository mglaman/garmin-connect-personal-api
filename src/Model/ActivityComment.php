<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Comment associated with an activity, including its text, author
 * details, creation and update timestamps, likes, and the requesting
 * user's edit and delete permissions
 *
 * Generated from the ActivityCommentDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ActivityComment
{
    public function __construct(
        /**
         * @var string|null
         */
        public ?string $conversationCommentUuid = null,
        /**
         * @var int|null
         */
        public ?int $conversationCommentPk = null,
        /**
         * @var string|null
         */
        public ?string $conversationUuid = null,
        /**
         * @var int|null
         */
        public ?int $activityCommentPk = null,
        /**
         * @var int|null
         */
        public ?int $authorSocProfilePk = null,
        /**
         * @var string|null
         */
        public ?string $authorDisplayName = null,
        /**
         * @var string|null
         */
        public ?string $authorFullName = null,
        /**
         * @var int|null
         */
        public ?int $authorUserProfilePk = null,
        /**
         * @var string|null
         */
        public ?string $authorImageUrl = null,
        /**
         * @var string|null
         */
        public ?string $body = null,
        /**
         * @var int|null
         */
        public ?int $activityId = null,
        /**
         * @var int|null
         */
        public ?int $activityCommentLikeCount = null,
        /**
         * @var bool|null
         */
        public ?bool $requestorCanEdit = null,
        /**
         * @var bool|null
         */
        public ?bool $requestorCanDelete = null,
        /**
         * @var bool|null
         */
        public ?bool $authorPro = null,
        /**
         * Comment creation date and time, in RFC 3339 date-time format
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $createDate = null,
        /**
         * Comment last update date and time, in RFC 3339 date-time format
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $lastUpdatedDate = null,
        /**
         * @var bool|null
         */
        public ?bool $activityCommentLikedByUser = null,
        /**
         * @var list<string>|null
         */
        public ?array $activityCommentLikeDisplayNames = null,
        /**
         * @var list<string>|null
         */
        public ?array $activityCommentLikeFullNames = null,
        /**
         * @var int|null
         */
        public ?int $groupPk = null,
        /**
         * @var list<UserInfo>|null
         */
        public ?array $activityCommentLikeAuthors = null,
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
            conversationCommentUuid: Hydrator::string($data, 'conversationCommentUuid'),
            conversationCommentPk: Hydrator::int($data, 'conversationCommentPk'),
            conversationUuid: Hydrator::string($data, 'conversationUuid'),
            activityCommentPk: Hydrator::int($data, 'activityCommentPk'),
            authorSocProfilePk: Hydrator::int($data, 'authorSocProfilePk'),
            authorDisplayName: Hydrator::string($data, 'authorDisplayName'),
            authorFullName: Hydrator::string($data, 'authorFullName'),
            authorUserProfilePk: Hydrator::int($data, 'authorUserProfilePk'),
            authorImageUrl: Hydrator::string($data, 'authorImageUrl'),
            body: Hydrator::string($data, 'body'),
            activityId: Hydrator::int($data, 'activityId'),
            activityCommentLikeCount: Hydrator::int($data, 'activityCommentLikeCount'),
            requestorCanEdit: Hydrator::bool($data, 'requestorCanEdit'),
            requestorCanDelete: Hydrator::bool($data, 'requestorCanDelete'),
            authorPro: Hydrator::bool($data, 'authorPro'),
            createDate: Hydrator::string($data, 'createDate'),
            lastUpdatedDate: Hydrator::string($data, 'lastUpdatedDate'),
            activityCommentLikedByUser: Hydrator::bool($data, 'activityCommentLikedByUser'),
            activityCommentLikeDisplayNames: Hydrator::strings($data, 'activityCommentLikeDisplayNames'),
            activityCommentLikeFullNames: Hydrator::strings($data, 'activityCommentLikeFullNames'),
            groupPk: Hydrator::int($data, 'groupPk'),
            activityCommentLikeAuthors: Hydrator::list($data, 'activityCommentLikeAuthors', UserInfo::fromArray(...)),
        );
    }
}
