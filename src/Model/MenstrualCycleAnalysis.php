<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The MenstrualCycleAnalysisDTO schema.
 *
 * Generated from the MenstrualCycleAnalysisDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class MenstrualCycleAnalysis
{
    public function __construct(
        /**
         * Analysis of the user's cycle type provided by firstbeat algorithm.
         *
         * @var CycleTypeAnalysis|null
         */
        public ?CycleTypeAnalysis $cycleTypeAnalysis = null,
        /**
         * Indicates whether perimenopause was detected for the user
         *
         * Example: true.
         *
         * @var bool|null
         */
        public ?bool $perimenopauseDetected = null,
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
            cycleTypeAnalysis: Hydrator::object($data, 'cycleTypeAnalysis', CycleTypeAnalysis::fromArray(...)),
            perimenopauseDetected: Hydrator::bool($data, 'perimenopauseDetected'),
        );
    }
}
