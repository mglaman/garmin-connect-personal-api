<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The GradeValueDTO schema.
 *
 * Generated from the GradeValueDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class GradeValue
{
    public function __construct(
        /**
         * Key identifying the climbing grade within the specified scale. For
         * example, _5_1 represents grade 5.1 on the YDS scale.
         *
         * Example: '_5_1'.
         *
         * @var string|null
         */
        public ?string $valueKey = null,
        /**
         * One of: YDS, UIAA, FRENCH, BRITISH_ADJECTIVAL, BRITISH_TECHNICAL,
         * EWBANK, BRAZILIAN, SAXON, VERMIN, FONT, DANKYU, YDS_PM.
         *
         * @var string|null
         */
        public ?string $scale = null,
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
            valueKey: Hydrator::string($data, 'valueKey'),
            scale: Hydrator::string($data, 'scale'),
        );
    }
}
