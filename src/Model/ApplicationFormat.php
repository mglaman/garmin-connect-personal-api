<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Source file format associated with the activity.
 *
 * Generated from the ApplicationFormatDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class ApplicationFormat
{
    public function __construct(
        /**
         * Stored file-format identifier: 1 for tcx, 2 for gpx, 3 for
         * deviceXml, 4 for hst, 5 for axm, 6 for kml, or 7 for fit
         *
         * @var int|null
         */
        public ?int $formatId = null,
        /**
         * Name corresponding to formatId, such as tcx, gpx, deviceXml, hst,
         * axm, kml, or fit
         *
         * Example: 'fit'.
         *
         * @var string|null
         */
        public ?string $formatKey = null,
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
            formatId: Hydrator::int($data, 'formatId'),
            formatKey: Hydrator::string($data, 'formatKey'),
        );
    }
}
