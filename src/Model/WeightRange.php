<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Represents a range of weight summaries, including daily summaries,
 * the total average, and adjacent weights.
 *
 * Generated from the WeightRangeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class WeightRange
{
    public function __construct(
        /**
         * Daily weight summaries within the requested date range.
         *
         * @var list<DailyWeightSummary>|null
         */
        public ?array $dailyWeightSummaries = null,
        /**
         * Average measurements calculated over the requested date range.
         *
         * @var WeightAverage|null
         */
        public ?WeightAverage $totalAverage = null,
        /**
         * Latest weight measurement before the requested date range, for graph
         * context.
         *
         * @var DateWeight|null
         */
        public ?DateWeight $previousDateWeight = null,
        /**
         * Earliest weight measurement after the requested date range, for
         * graph context.
         *
         * @var DateWeight|null
         */
        public ?DateWeight $nextDateWeight = null,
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
            dailyWeightSummaries: Hydrator::list($data, 'dailyWeightSummaries', DailyWeightSummary::fromArray(...)),
            totalAverage: Hydrator::object($data, 'totalAverage', WeightAverage::fromArray(...)),
            previousDateWeight: Hydrator::object($data, 'previousDateWeight', DateWeight::fromArray(...)),
            nextDateWeight: Hydrator::object($data, 'nextDateWeight', DateWeight::fromArray(...)),
        );
    }
}
