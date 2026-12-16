<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi;

use Mglaman\GarminConnectPersonalApi\Exception\ApiException;
use Mglaman\GarminConnectPersonalApi\Exception\InvalidApiKeyException;
use Mglaman\GarminConnectPersonalApi\Exception\UnexpectedResponseException;
use Mglaman\GarminConnectPersonalApi\Model\ActivitySummary;
use Mglaman\GarminConnectPersonalApi\Model\ActivityWorkout;
use Mglaman\GarminConnectPersonalApi\Model\ApiDocumentListUserDailySummaryV2;
use Mglaman\GarminConnectPersonalApi\Model\BodyBatteryDailyReport;
use Mglaman\GarminConnectPersonalApi\Model\DailyHeartRate;
use Mglaman\GarminConnectPersonalApi\Model\DailyNutritionSummary;
use Mglaman\GarminConnectPersonalApi\Model\DailySleep;
use Mglaman\GarminConnectPersonalApi\Model\DailySpO2AndAcclimation;
use Mglaman\GarminConnectPersonalApi\Model\DateWeight;
use Mglaman\GarminConnectPersonalApi\Model\DetailedMenstrualCycleDay;
use Mglaman\GarminConnectPersonalApi\Model\FitnessAge;
use Mglaman\GarminConnectPersonalApi\Model\HeartRateZones;
use Mglaman\GarminConnectPersonalApi\Model\HrvChart;
use Mglaman\GarminConnectPersonalApi\Model\HrvDailySummary;
use Mglaman\GarminConnectPersonalApi\Model\MaxMet;
use Mglaman\GarminConnectPersonalApi\Model\MenstrualCycleSummary;
use Mglaman\GarminConnectPersonalApi\Model\MultiValueWellnessChartItem;
use Mglaman\GarminConnectPersonalApi\Model\SimpleActivityType;
use Mglaman\GarminConnectPersonalApi\Model\StepsDailyStat;
use Mglaman\GarminConnectPersonalApi\Model\SummarizedActivity;
use Mglaman\GarminConnectPersonalApi\Model\UserDailyHydration;
use Mglaman\GarminConnectPersonalApi\Model\UserDailySummary;
use Mglaman\GarminConnectPersonalApi\Model\UserGoalsRange;
use Mglaman\GarminConnectPersonalApi\Model\UserSettings;
use Mglaman\GarminConnectPersonalApi\Model\WeightRange;
use Mglaman\GarminConnectPersonalApi\Model\WellnessActivitySummary;
use Mglaman\GarminConnectPersonalApi\Token\AccessToken;
use Mglaman\GarminConnectPersonalApi\Token\InMemoryTokenStore;
use Mglaman\GarminConnectPersonalApi\Token\TokenStore;
use Psr\Clock\ClockInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * A client for the Garmin Connect Personal API.
 *
 * The Personal API isn't OAuth2. A personal API key, created in Garmin
 * Connect, is traded for an access token that lasts 24 hours. The client
 * trades it when the stored token is missing or about to expire.
 *
 * Every method throws the same exceptions:
 * - InvalidApiKeyException when Garmin refuses the API key.
 * - ApiException when Garmin answers with an error status.
 * - UnexpectedResponseException when the answer can't be read.
 * - Psr\Http\Client\ClientExceptionInterface when Garmin can't be reached.
 *
 * Dates are Y-m-d strings or DateTimeInterface objects.
 *
 * @see https://developer.garmin.com/gc-developer-program/personal/swagger-docs/
 */
final class Client
{
    public const string BASE_URL = 'https://personal.connectapi.garmin.com';

    /**
     * The base URL for accounts in China.
     */
    public const string BASE_URL_CHINA = 'https://personal.connectapi.garmin.cn';

    /**
     * How long a token lasts, per Garmin's FAQ, for a token with no exp claim.
     */
    private const int TOKEN_LIFETIME = 86400;

    /**
     * The most activities searchActivities() returns in one page.
     */
    private const int PAGE_SIZE = 100;

    private readonly TokenStore $tokens;

    public function __construct(
        private readonly ClientInterface $httpClient,
        private readonly RequestFactoryInterface $requestFactory,
        #[\SensitiveParameter]
        private readonly string $apiKey,
        ?TokenStore $tokens = null,
        private readonly ?ClockInterface $clock = null,
        private readonly string $baseUrl = self::BASE_URL,
    ) {
        $this->tokens = $tokens ?? new InMemoryTokenStore();
    }

    /**
     * Gets a token, trading the API key for a new one when it's needed.
     */
    public function accessToken(): AccessToken
    {
        $token = $this->tokens->get();
        if ($token !== null && !$token->isExpired($this->now())) {
            return $token;
        }
        $token = $this->exchangeApiKey();
        $this->tokens->set($token);
        return $token;
    }

    /**
     * Gets the activity types Garmin supports.
     *
     * @return list<SimpleActivityType>
     */
    public function activityTypes(): array
    {
        return $this->list('/activity-service/activity/activityTypes/simple', [], SimpleActivityType::fromArray(...));
    }

    /**
     * Gets an activity's details, including its sensors and summary.
     */
    public function activity(int $activityId): ActivitySummary
    {
        return ActivitySummary::fromArray($this->json("/activity-service/activity/$activityId"));
    }

    /**
     * Gets the structured workouts followed during an activity.
     *
     * @return list<ActivityWorkout>
     *   The workouts, or an empty list when none was followed.
     */
    public function activityWorkouts(int $activityId): array
    {
        return $this->list("/activity-service/activity/$activityId/workouts", [], ActivityWorkout::fromArray(...));
    }

    /**
     * Searches activities, one page at a time.
     *
     * @param array<string, scalar|list<string>|\DateTimeInterface|null> $query
     *   The search parameters from Garmin's OpenAPI document, like
     *   activityType, startDate, endDate, start, and limit. Child types are
     *   included when searching by type.
     *
     * @return list<SummarizedActivity>
     *   The activities, newest first.
     */
    public function searchActivities(array $query = []): array
    {
        return $this->list(
            '/activitylist-service/activities/search/activities',
            $query,
            SummarizedActivity::fromArray(...),
        );
    }

    /**
     * Gets every activity in a date range, following the pages.
     *
     * @param string|null $activityType
     *   An activity type key, like running, or null for every type. Child
     *   types are included, so running includes trail and treadmill runs.
     * @param int $max
     *   Stops paging at this many activities, in case Garmin ignores the
     *   range.
     *
     * @return list<SummarizedActivity>
     *   The activities, newest first.
     */
    public function activitiesBetween(
        string|\DateTimeInterface $startDate,
        string|\DateTimeInterface $endDate,
        ?string $activityType = null,
        int $max = 1000,
    ): array {
        $found = [];
        $start = 0;
        do {
            $page = $this->searchActivities([
                'activityType' => $activityType,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'start' => $start,
                'limit' => self::PAGE_SIZE,
            ]);
            array_push($found, ...$page);
            $start += self::PAGE_SIZE;
        } while (count($page) === self::PAGE_SIZE && $start < $max);
        return $found;
    }

    /**
     * Downloads the file the device recorded for an activity, as a zip file.
     *
     * @return string
     *   The zip file's bytes.
     */
    public function downloadActivity(int $activityId): string
    {
        return (string) $this->send("/download-service/files/activity/$activityId")->getBody();
    }

    /**
     * Gets the FIT file the device recorded for an activity.
     *
     * This is the only place the Personal API has laps, records, and running
     * dynamics. Read it with Fit\Decoder.
     *
     * @return string
     *   The FIT file's bytes.
     */
    public function activityFit(int $activityId): string
    {
        $zip = $this->downloadActivity($activityId);
        // ZipArchive only opens files.
        $path = tempnam(sys_get_temp_dir(), 'garmin_fit');
        if ($path === false) {
            throw new UnexpectedResponseException('Could not save the activity file from Garmin.');
        }
        try {
            file_put_contents($path, $zip);
            $archive = new \ZipArchive();
            if ($archive->open($path, \ZipArchive::RDONLY) !== true) {
                throw new UnexpectedResponseException('Garmin did not send the activity file as a zip file.');
            }
            try {
                for ($i = 0; $i < $archive->numFiles; $i++) {
                    $name = $archive->getNameIndex($i);
                    if (is_string($name) && str_ends_with(strtolower($name), '.fit')) {
                        $fit = $archive->getFromIndex($i);
                        if ($fit === false) {
                            throw new UnexpectedResponseException('Could not read the activity file from Garmin.');
                        }
                        return $fit;
                    }
                }
            } finally {
                $archive->close();
            }
            throw new UnexpectedResponseException('The activity file from Garmin has no FIT file in it.');
        } finally {
            unlink($path);
        }
    }

    /**
     * Gets the heart rate zones for each sport.
     *
     * @return list<HeartRateZones>
     */
    public function heartRateZones(?bool $generateDefaults = null): array
    {
        return $this->list(
            '/biometric-service/heartRateZones/v2',
            ['generateDefaults' => $generateDefaults],
            HeartRateZones::fromArray(...),
        );
    }

    /**
     * @return list<FitnessAge>
     */
    public function fitnessAge(string|\DateTimeInterface $calendarDate, ?bool $fullHistoryScan = null): array
    {
        return $this->list(
            '/fitnessage-service/fitnessage/v2/' . self::date($calendarDate),
            ['fullHistoryScan' => $fullHistoryScan],
            FitnessAge::fromArray(...),
        );
    }

    public function weightGoals(
        string|\DateTimeInterface $startDate,
        string|\DateTimeInterface $endDate,
    ): UserGoalsRange {
        return UserGoalsRange::fromArray($this->json(
            '/goal-service/goal/user/effective/weightgoal/' . self::date($startDate) . '/' . self::date($endDate),
        ));
    }

    /**
     * Gets a night's HRV readings.
     */
    public function hrv(string|\DateTimeInterface $calendarDate): HrvChart
    {
        return HrvChart::fromArray($this->json('/hrv-service/hrv/' . self::date($calendarDate)));
    }

    /**
     * Gets the nightly HRV summaries in a date range.
     */
    public function hrvDaily(string|\DateTimeInterface $fromDate, string|\DateTimeInterface $toDate): HrvDailySummary
    {
        return HrvDailySummary::fromArray($this->json(
            '/hrv-service/hrv/daily/' . self::date($fromDate) . '/' . self::date($toDate),
        ));
    }

    /**
     * Gets the daily VO2 max estimates in a date range.
     *
     * @param list<string> $sport
     *   Sports to include, or every sport when empty.
     *
     * @return list<MaxMet>
     */
    public function maxMet(
        string|\DateTimeInterface $startDate,
        string|\DateTimeInterface $endDate,
        array $sport = [],
    ): array {
        return $this->list(
            '/metrics-service/metrics/maxmet/daily/' . self::date($startDate) . '/' . self::date($endDate),
            ['sport' => $sport],
            MaxMet::fromArray(...),
        );
    }

    /**
     * Gets a day's food log.
     *
     * @param array<string, bool|int|null> $query
     *   Optional includeGoals, includeNutrition, includeMedia, and mealId.
     */
    public function foodLogs(string|\DateTimeInterface $date, array $query = []): DailyNutritionSummary
    {
        $path = '/nutrition-service/food/logs/' . self::date($date);
        return DailyNutritionSummary::fromArray($this->json($path, $query));
    }

    public function menstrualCycleSummary(string|\DateTimeInterface $calendarDate): MenstrualCycleSummary
    {
        return MenstrualCycleSummary::fromArray($this->json(
            '/periodichealth-service/menstrualcycle/summary/' . self::date($calendarDate),
        ));
    }

    /**
     * @param array<string, string|bool|\DateTimeInterface|null> $query
     *   Optional todayDate, reducedResponse, skipbm, and includeAnalysis.
     */
    public function menstrualCycleDay(
        string|\DateTimeInterface $calendarDate,
        array $query = [],
    ): DetailedMenstrualCycleDay {
        return DetailedMenstrualCycleDay::fromArray($this->json(
            '/periodichealth-service/menstrualcycle/dayview/' . self::date($calendarDate),
            $query,
        ));
    }

    /**
     * Gets the sleep that ended on a date.
     */
    public function dailySleep(string|\DateTimeInterface $date): DailySleep
    {
        return DailySleep::fromArray($this->json('/sleep-service/sleep/dailySleep', ['date' => $date]));
    }

    /**
     * Gets the sleep summaries in a date range.
     *
     * @return list<DailySleep>
     */
    public function dailySleepSummaries(string|\DateTimeInterface $startDate, string|\DateTimeInterface $endDate): array
    {
        return $this->list(
            '/sleep-service/sleep/dailySleepSummariesByDate',
            ['startDate' => $startDate, 'endDate' => $endDate],
            DailySleep::fromArray(...),
        );
    }

    public function userSettings(): UserSettings
    {
        return UserSettings::fromArray($this->json('/userprofile-service/userprofile/settings'));
    }

    /**
     * @return list<UserDailyHydration>
     */
    public function dailyHydration(string|\DateTimeInterface $startDate, string|\DateTimeInterface $endDate): array
    {
        return $this->list(
            '/usersummary-service/stats/hydration/daily/' . self::date($startDate) . '/' . self::date($endDate),
            [],
            UserDailyHydration::fromArray(...),
        );
    }

    /**
     * @return list<StepsDailyStat>
     */
    public function dailySteps(string|\DateTimeInterface $startDate, string|\DateTimeInterface $endDate): array
    {
        return $this->list(
            '/usersummary-service/stats/steps/daily/' . self::date($startDate) . '/' . self::date($endDate),
            [],
            StepsDailyStat::fromArray(...),
        );
    }

    /**
     * @return list<MultiValueWellnessChartItem>
     */
    public function dailyStress(string|\DateTimeInterface $startDate, string|\DateTimeInterface $endDate): array
    {
        return $this->list(
            '/usersummary-service/stats/stress/daily/' . self::date($startDate) . '/' . self::date($endDate),
            [],
            MultiValueWellnessChartItem::fromArray(...),
        );
    }

    public function dailySummary(string|\DateTimeInterface $calendarDate): UserDailySummary
    {
        return UserDailySummary::fromArray($this->json('/usersummary-service/usersummary/daily', [
            'calendarDate' => $calendarDate,
        ]));
    }

    /**
     * Gets the daily summaries in a date range.
     *
     * These have resting heart rate, stress, Body Battery, steps, and
     * intensity minutes, in the list's data property.
     */
    public function dailySummaries(
        string|\DateTimeInterface $startDate,
        string|\DateTimeInterface $endDate,
    ): ApiDocumentListUserDailySummaryV2 {
        return ApiDocumentListUserDailySummaryV2::fromArray($this->json('/usersummary-service/v2/dailysummaries', [
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]));
    }

    /**
     * Gets every weigh-in in a date range.
     *
     * @return list<DateWeight>
     */
    public function weights(string|\DateTimeInterface $startDate, string|\DateTimeInterface $endDate): array
    {
        return $this->list(
            '/weight-service/weight/all/' . self::date($startDate) . '/' . self::date($endDate),
            [],
            DateWeight::fromArray(...),
        );
    }

    /**
     * Gets the weigh-ins in a date range, summarized by day.
     */
    public function weightRange(
        string|\DateTimeInterface $startDate,
        string|\DateTimeInterface $endDate,
        ?bool $includeAll = null,
    ): WeightRange {
        return WeightRange::fromArray($this->json(
            '/weight-service/weight/range/' . self::date($startDate) . '/' . self::date($endDate),
            ['includeAll' => $includeAll],
        ));
    }

    /**
     * Gets the Body Battery reports in a date range.
     *
     * @return list<BodyBatteryDailyReport>
     */
    public function bodyBatteryReports(
        string|\DateTimeInterface $startDate,
        string|\DateTimeInterface $endDate,
        ?int $chunks = null,
    ): array {
        return $this->list(
            '/wellness-service/wellness/bodyBattery/reports/daily',
            ['startDate' => $startDate, 'endDate' => $endDate, 'chunks' => $chunks],
            BodyBatteryDailyReport::fromArray(...),
        );
    }

    public function spO2Acclimation(string|\DateTimeInterface $calendarDate): DailySpO2AndAcclimation
    {
        return DailySpO2AndAcclimation::fromArray($this->json(
            '/wellness-service/wellness/daily/spo2acclimation/' . self::date($calendarDate),
        ));
    }

    public function dailyHeartRate(string|\DateTimeInterface $date): DailyHeartRate
    {
        return DailyHeartRate::fromArray($this->json('/wellness-service/wellness/dailyHeartRate', ['date' => $date]));
    }

    /**
     * Gets the wellness activities, like breathwork, in a date range.
     *
     * @return list<WellnessActivitySummary>
     */
    public function wellnessActivities(string|\DateTimeInterface $fromDate, string|\DateTimeInterface $untilDate): array
    {
        return $this->list(
            '/wellnessactivity-service/activity/summary/range/' . self::date($fromDate) . '/' . self::date($untilDate),
            [],
            WellnessActivitySummary::fromArray(...),
        );
    }

    /**
     * Trades the API key for a new access token.
     *
     * Garmin answers with the bare token as text, not an OAuth2 JSON body.
     */
    private function exchangeApiKey(): AccessToken
    {
        if ($this->apiKey === '') {
            throw new InvalidApiKeyException('No Garmin Connect personal API key was given.');
        }
        $uri = $this->baseUrl . '/personalapitoken-service/personal-api/personal-api-key/token';
        $request = $this->requestFactory->createRequest('POST', $uri)
            ->withHeader('Authorization', 'ApiKey ' . $this->apiKey);
        $response = $this->httpClient->sendRequest($request);
        if ($response->getStatusCode() === 401) {
            throw new InvalidApiKeyException(
                'Garmin refused the personal API key. It may have expired or been deleted.',
                $response,
            );
        }
        if ($response->getStatusCode() >= 400) {
            throw ApiException::fromResponse($response, $uri);
        }
        $jwt = trim((string) $response->getBody());
        if ($jwt === '') {
            throw new UnexpectedResponseException('Garmin did not return an access token.');
        }
        return new AccessToken($jwt, $this->expiration($jwt));
    }

    /**
     * Reads the expiration from the token's exp claim.
     *
     * The signature isn't checked. The claim only decides when to ask for a
     * new token, and Garmin validates the token itself.
     */
    private function expiration(string $jwt): int
    {
        $payload = explode('.', $jwt)[1] ?? '';
        $claims = json_decode((string) base64_decode(strtr($payload, '-_', '+/')), true);
        // JWT allows a decimal exp, so accept any number.
        if (is_array($claims) && (is_int($claims['exp'] ?? null) || is_float($claims['exp'] ?? null))) {
            return (int) $claims['exp'];
        }
        return $this->now() + self::TOKEN_LIFETIME;
    }

    /**
     * Sends an authenticated GET request.
     *
     * @param array<string, scalar|list<string>|\DateTimeInterface|null> $query
     */
    private function send(string $path, array $query = []): ResponseInterface
    {
        $uri = $this->baseUrl . $path . self::query($query);
        $request = $this->requestFactory->createRequest('GET', $uri)
            ->withHeader('Authorization', 'Bearer ' . $this->accessToken()->token);
        $response = $this->httpClient->sendRequest($request);
        if ($response->getStatusCode() >= 400) {
            throw ApiException::fromResponse($response, $uri);
        }
        return $response;
    }

    /**
     * Gets a path that answers with JSON.
     *
     * @param array<string, scalar|list<string>|\DateTimeInterface|null> $query
     *
     * @return array<mixed>
     */
    private function json(string $path, array $query = []): array
    {
        $response = $this->send($path, $query);
        $body = (string) $response->getBody();
        // Garmin answers 204, or 200 with no body, when there is no data.
        if (trim($body) === '') {
            return [];
        }
        try {
            $data = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new UnexpectedResponseException("Garmin's answer to $path is not JSON.", previous: $e);
        }
        if (!is_array($data)) {
            throw new UnexpectedResponseException("Garmin's answer to $path is a JSON value, not an object or list.");
        }
        return $data;
    }

    /**
     * Gets a path that answers with a JSON list, as models.
     *
     * @template T of object
     *
     * @param array<string, scalar|list<string>|\DateTimeInterface|null> $query
     * @param callable(array<mixed>): T $from
     *
     * @return list<T>
     */
    private function list(string $path, array $query, callable $from): array
    {
        $models = [];
        foreach ($this->json($path, $query) as $item) {
            if (is_array($item)) {
                $models[] = $from($item);
            }
        }
        return $models;
    }

    /**
     * Builds a query string the way Garmin's Spring services read one.
     *
     * Booleans are true or false, lists repeat the parameter, and null and
     * empty lists are left out.
     *
     * @param array<string, scalar|list<string>|\DateTimeInterface|null> $query
     */
    private static function query(array $query): string
    {
        $pairs = [];
        foreach ($query as $name => $value) {
            $values = is_array($value) ? $value : [$value];
            foreach ($values as $item) {
                if ($item === null) {
                    continue;
                }
                $item = match (true) {
                    is_bool($item) => $item ? 'true' : 'false',
                    $item instanceof \DateTimeInterface => self::date($item),
                    default => (string) $item,
                };
                $pairs[] = rawurlencode($name) . '=' . rawurlencode($item);
            }
        }
        return $pairs === [] ? '' : '?' . implode('&', $pairs);
    }

    private static function date(string|\DateTimeInterface $date): string
    {
        return $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : $date;
    }

    private function now(): int
    {
        return $this->clock?->now()->getTimestamp() ?? time();
    }
}
