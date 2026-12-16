<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The HrvChartDTO schema.
 *
 * Generated from the HrvChartDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HrvChart
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $userProfilePk = null,
        /**
         * @var HrvSummary|null
         */
        public ?HrvSummary $hrvSummary = null,
        /**
         * The list of individual HRV readings
         *
         * @var list<HrvReading>|null
         */
        public ?array $hrvReadings = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $startTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $endTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $startTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $endTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepStartTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepEndTimestampGMT = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepStartTimestampLocal = null,
        /**
         * iso 8601 timestamp without GMT offset or 'Z' indicator!
         *
         * @var string|null
         */
        public ?string $sleepEndTimestampLocal = null,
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
            hrvSummary: Hydrator::object($data, 'hrvSummary', HrvSummary::fromArray(...)),
            hrvReadings: Hydrator::list($data, 'hrvReadings', HrvReading::fromArray(...)),
            startTimestampGMT: Hydrator::string($data, 'startTimestampGMT'),
            endTimestampGMT: Hydrator::string($data, 'endTimestampGMT'),
            startTimestampLocal: Hydrator::string($data, 'startTimestampLocal'),
            endTimestampLocal: Hydrator::string($data, 'endTimestampLocal'),
            sleepStartTimestampGMT: Hydrator::string($data, 'sleepStartTimestampGMT'),
            sleepEndTimestampGMT: Hydrator::string($data, 'sleepEndTimestampGMT'),
            sleepStartTimestampLocal: Hydrator::string($data, 'sleepStartTimestampLocal'),
            sleepEndTimestampLocal: Hydrator::string($data, 'sleepEndTimestampLocal'),
        );
    }
}
