<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Represents a summary of weight measurements for a specific date.
 *
 * Generated from the DailyWeightSummary schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailyWeightSummary
{
    public function __construct(
        /**
         * Calendar date represented by this summary. Date YYYY-MM-DD format
         *
         * @var string|null
         */
        public ?string $summaryDate = null,
        /**
         * Number of weight entries recorded for this date.
         *
         * @var int|null
         */
        public ?int $numOfWeightEntries = null,
        /**
         * Minimum weight recorded for this date.
         *
         * @var float|null
         */
        public ?float $minWeight = null,
        /**
         * Maximum weight recorded for this date.
         *
         * @var float|null
         */
        public ?float $maxWeight = null,
        /**
         * Latest weight measurement recorded for this date.
         *
         * @var DateWeight|null
         */
        public ?DateWeight $latestWeight = null,
        /**
         * All weight measurements recorded for this date.
         *
         * @var list<DateWeight>|null
         */
        public ?array $allWeightMetrics = null,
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
            summaryDate: Hydrator::string($data, 'summaryDate'),
            numOfWeightEntries: Hydrator::int($data, 'numOfWeightEntries'),
            minWeight: Hydrator::float($data, 'minWeight'),
            maxWeight: Hydrator::float($data, 'maxWeight'),
            latestWeight: Hydrator::object($data, 'latestWeight', DateWeight::fromArray(...)),
            allWeightMetrics: Hydrator::list($data, 'allWeightMetrics', DateWeight::fromArray(...)),
        );
    }
}
