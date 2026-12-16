<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The FitnessAgeDTO schema.
 *
 * Generated from the FitnessAgeDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class FitnessAge
{
    public function __construct(
        /**
         * The user's actual age.
         *
         * @var int|null
         */
        public ?int $chronologicalAge = null,
        /**
         * The user's calculated Fitness Age.
         *
         * @var float|null
         */
        public ?float $fitnessAge = null,
        /**
         * The achievable Fitness Age for the user.
         *
         * @var float|null
         */
        public ?float $achievableFitnessAge = null,
        /**
         * Previous Fitness Age for the user.
         *
         * @var float|null
         */
        public ?float $previousFitnessAge = null,
        /**
         * Details on the components that contributed to the user's Fitness
         * Age. Components include Vigorous Days, Vigorous Minutes, Resting
         * Heart Rate, BMI/Body Fat Percentage.
         *
         * @var array<string, FitnessAgeComponent>|null
         */
        public ?array $components = null,
        /**
         * The timestamp when the Fitness Age information was last updated.
         *
         * @var string|null
         */
        public ?string $lastUpdated = null,
        /**
         * If there is no Fitness Age available, the reason why it is missing
         * will be provided.
         *
         * One of: USER_EMPTY_AGE, USER_UNDER_AGE, USER_OVER_AGE,
         * USER_PREGNANT.
         *
         * @var string|null
         */
        public ?string $invalidReason = null,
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
            chronologicalAge: Hydrator::int($data, 'chronologicalAge'),
            fitnessAge: Hydrator::float($data, 'fitnessAge'),
            achievableFitnessAge: Hydrator::float($data, 'achievableFitnessAge'),
            previousFitnessAge: Hydrator::float($data, 'previousFitnessAge'),
            components: Hydrator::map($data, 'components', FitnessAgeComponent::fromArray(...)),
            lastUpdated: Hydrator::string($data, 'lastUpdated'),
            invalidReason: Hydrator::string($data, 'invalidReason'),
        );
    }
}
