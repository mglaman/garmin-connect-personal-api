<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The FitnessAgeComponent schema.
 *
 * Generated from the FitnessAgeComponent schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class FitnessAgeComponent
{
    public function __construct(
        /**
         * The current value of the component.
         *
         * @var float|null
         */
        public ?float $value = null,
        /**
         * The target value of the component that would result in the best
         * possible Fitness Age.
         *
         * @var float|null
         */
        public ?float $targetValue = null,
        /**
         * The difference between the current value and the target value.
         *
         * @var float|null
         */
        public ?float $improvementValue = null,
        /**
         * Potential Fitness Age if the user were to achieve the target value
         * for this component.
         *
         * @var float|null
         */
        public ?float $potentialAge = null,
        /**
         * The relative priority of this component.
         *
         * @var float|null
         */
        public ?float $priority = null,
        /**
         * Whether the data in this component is considered stale. Stale data
         * means it has not been updated recently and may not reflect the
         * user's current state.
         *
         * @var bool|null
         */
        public ?bool $stale = null,
        /**
         * List of stale data inputs.
         *
         * @var list<string>|null
         */
        public ?array $staleInputs = null,
        /**
         * Last date when the component was measured.
         *
         * @var string|null
         */
        public ?string $lastMeasurementDate = null,
        /**
         * Number of weeks of Intensity Minutes data that was used to calculate
         * Vigorous Days or Vigorous Weeks component.
         *
         * @var int|null
         */
        public ?int $numOfWeeksForIm = null,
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
            value: Hydrator::float($data, 'value'),
            targetValue: Hydrator::float($data, 'targetValue'),
            improvementValue: Hydrator::float($data, 'improvementValue'),
            potentialAge: Hydrator::float($data, 'potentialAge'),
            priority: Hydrator::float($data, 'priority'),
            stale: Hydrator::bool($data, 'stale'),
            staleInputs: Hydrator::strings($data, 'staleInputs'),
            lastMeasurementDate: Hydrator::string($data, 'lastMeasurementDate'),
            numOfWeeksForIm: Hydrator::int($data, 'numOfWeeksForIm'),
        );
    }
}
