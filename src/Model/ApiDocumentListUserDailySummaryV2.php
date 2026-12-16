<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The ApiDocumentListUserDailySummaryV2DTO schema.
 *
 * Generated from the ApiDocumentListUserDailySummaryV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ApiDocumentListUserDailySummaryV2
{
    public function __construct(
        /**
         * @var list<UserDailySummaryV2>|null
         */
        public ?array $data = null,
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
            data: Hydrator::list($data, 'data', UserDailySummaryV2::fromArray(...)),
        );
    }
}
