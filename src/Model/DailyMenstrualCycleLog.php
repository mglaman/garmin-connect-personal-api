<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The user's self-reported menstrual cycle log data for a single
 * calendar day.
 *
 * Generated from the DailyMenstrualCycleLogDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class DailyMenstrualCycleLog
{
    public function __construct(
        /**
         * List of baby movement (kick count) entries logged for this day, if
         * tracking pregnancy.
         *
         * @var list<BabyMovement>|null
         */
        public ?array $babyMovements = null,
        /**
         * @var ConnectDate|null
         */
        public ?ConnectDate $calendarDate = null,
        /**
         * List of discharge types logged for this day.
         *
         * @var list<string>|null
         */
        public ?array $discharge = null,
        /**
         * The menstrual flow level logged for this day.
         *
         * @var string|null
         */
        public ?string $flow = null,
        /**
         * Indicates whether any baby movement was logged for this day.
         *
         * @var bool|null
         */
        public ?bool $hasBabyMovement = null,
        /**
         * Indicates whether a glucose reading was logged for this day.
         *
         * @var bool|null
         */
        public ?bool $hasGlucoseLog = null,
        /**
         * List of mood types logged for this day.
         *
         * @var list<string>|null
         */
        public ?array $moods = null,
        /**
         * Free-text notes entered by the user for this day.
         *
         * @var string|null
         */
        public ?string $notes = null,
        /**
         * Indicates whether this day was marked/predicted as the ovulation
         * day.
         *
         * @var bool|null
         */
        public ?bool $ovulationDay = null,
        /**
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $reportTimestamp = null,
        /**
         * The sex drive level logged for this day.
         *
         * @var string|null
         */
        public ?string $sexDrive = null,
        /**
         * The sexual activity type logged for this day.
         *
         * @var string|null
         */
        public ?string $sexualActivity = null,
        /**
         * List of symptoms logged for this day.
         *
         * @var list<string>|null
         */
        public ?array $symptoms = null,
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
            babyMovements: Hydrator::list($data, 'babyMovements', BabyMovement::fromArray(...)),
            calendarDate: Hydrator::object($data, 'calendarDate', ConnectDate::fromArray(...)),
            discharge: Hydrator::strings($data, 'discharge'),
            flow: Hydrator::string($data, 'flow'),
            hasBabyMovement: Hydrator::bool($data, 'hasBabyMovement'),
            hasGlucoseLog: Hydrator::bool($data, 'hasGlucoseLog'),
            moods: Hydrator::strings($data, 'moods'),
            notes: Hydrator::string($data, 'notes'),
            ovulationDay: Hydrator::bool($data, 'ovulationDay'),
            reportTimestamp: Hydrator::object($data, 'reportTimestamp', ConnectTimestamp::fromArray(...)),
            sexDrive: Hydrator::string($data, 'sexDrive'),
            sexualActivity: Hydrator::string($data, 'sexualActivity'),
            symptoms: Hydrator::strings($data, 'symptoms'),
            userProfilePk: Hydrator::int($data, 'userProfilePk'),
        );
    }
}
