<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The HrvDailySummaryDTO schema.
 *
 * Generated from the HrvDailySummaryDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HrvDailySummary
{
    public function __construct(
        /**
         * @var list<HrvSummary>|null
         */
        public ?array $hrvSummaries = null,
        /**
         * @var int|null
         */
        public ?int $userProfilePk = null,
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
            hrvSummaries: Hydrator::list($data, 'hrvSummaries', HrvSummary::fromArray(...)),
            userProfilePk: Hydrator::int($data, 'userProfilePk'),
        );
    }
}
