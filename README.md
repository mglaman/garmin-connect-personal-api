# Garmin Connect Personal API

A PHP client for Garmin's [Garmin Connect Personal API](https://developer.garmin.com/gc-developer-program/personal/personal-api/), which reads your own Garmin Connect data with a personal API key.

It has:

- A PSR-18 client that trades the API key for a 24-hour token and renews it when it expires.
- Typed, read-only models for every schema in Garmin's [OpenAPI document](https://developer.garmin.com/gc-developer-program/personal/swagger-docs/).
- A FIT file decoder for the laps and records Garmin's API leaves out.
- The sets of a strength workout, with reps and weight, from the same files.
- The primary and secondary muscles Garmin Connect lists for each strength exercise.

The API is read-only. Garmin has no endpoints for writing, scheduled workouts, training readiness, or training status.

## Installation

```bash
composer require mglaman/garmin-connect-personal-api
```

It needs a PSR-18 HTTP client and a PSR-17 request factory. Guzzle provides both:

```bash
composer require guzzlehttp/guzzle
```

## Usage

Create a personal API key in Garmin Connect, then pass it to the client:

```php
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Psr7\HttpFactory;
use Mglaman\GarminConnectPersonalApi\Client;

$garmin = new Client(new HttpClient(), new HttpFactory(), getenv('GARMIN_PERSONAL_TOKEN'));

foreach ($garmin->activitiesBetween('2026-10-01', '2026-10-31', 'running') as $run) {
    printf("%s: %.1f km\n", $run->activityName, $run->distance / 1000);
}
```

Dates can be `Y-m-d` strings or `DateTimeInterface` objects. Accounts in China use `Client::BASE_URL_CHINA` as the `baseUrl` argument.

### Keeping the token

The client trades the API key for a token the first time it sends a request. By default it keeps the token in memory, so each process trades the key again. To keep it between requests, implement `Token\TokenStore` with your cache or database and pass it to the constructor:

```php
use Mglaman\GarminConnectPersonalApi\Token\AccessToken;
use Mglaman\GarminConnectPersonalApi\Token\TokenStore;

final class FileTokenStore implements TokenStore
{
    public function __construct(private readonly string $path)
    {
    }

    public function get(): ?AccessToken
    {
        if (!is_file($this->path)) {
            return null;
        }
        ['token' => $token, 'expires' => $expires] = json_decode(file_get_contents($this->path), true);
        return new AccessToken($token, $expires);
    }

    public function set(AccessToken $token): void
    {
        file_put_contents($this->path, json_encode(['token' => $token->token, 'expires' => $token->expires]));
    }
}
```

The token is renewed a minute before it expires. Pass a PSR-20 clock to the constructor to control the time it checks against.

### Errors

- `Exception\InvalidApiKeyException`: the key is empty, or Garmin rejected it. Keys expire after the period chosen when they were created.
- `Exception\ApiException`: Garmin answered with a 4xx or 5xx status. The code is the HTTP status, and `$response` holds the response.
- `Exception\UnexpectedResponseException`: the response wasn't JSON, or an activity download had no FIT file.
- `Psr\Http\Client\ClientExceptionInterface`: Garmin couldn't be reached.

## Models

Each schema in Garmin's OpenAPI document is a `final readonly` class in `Model\`, named without Garmin's `DTO` suffix. `ActivityDTO` is `Model\Activity`. Properties keep Garmin's JSON names, so the document stays the reference.

Every property is nullable, because Garmin leaves out fields it has no value for. `fromArray()` reads Garmin's JSON, and a value of the wrong type reads as `null` instead of throwing. Garmin sometimes sends a float where its document says integer, so those are rounded.

The models are generated from `resources/openapi.json`, a copy of the document Garmin's documentation page loads. To regenerate them after updating it:

```bash
php bin/generate-models
```

Where Garmin's document is wrong, `bin/generate-models` overrides it. The sleep start and end timestamps are documented as date strings, but Garmin sends epoch milliseconds.

## Client methods

| Method | Endpoint |
| --- | --- |
| `activityTypes()` | Activity types |
| `activity($id)` | One activity's details, sensors, and summary |
| `activityWorkouts($id)` | The workout followed during an activity |
| `searchActivities($query)` | One page of the activity search |
| `activitiesBetween($start, $end, $type, $max)` | Every activity in a date range, paged |
| `downloadActivity($id)` | The original activity file, zipped |
| `activityFit($id)` | The FIT file from that zip |
| `heartRateZones()` | Heart rate zones |
| `fitnessAge($date)` | Fitness age |
| `weightGoals($start, $end)` | Weight goals |
| `hrv($date)`, `hrvDaily($from, $to)` | Heart rate variability |
| `maxMet($start, $end)` | VO2 max estimates |
| `foodLogs($date)` | Nutrition |
| `menstrualCycleSummary($date)`, `menstrualCycleDay($date)` | Menstrual cycle |
| `dailySleep($date)`, `dailySleepSummaries($start, $end)` | Sleep |
| `userSettings()` | User settings |
| `dailyHydration`, `dailySteps`, `dailyStress` | Daily totals over a range |
| `dailySummary($date)`, `dailySummaries($start, $end)` | Daily summaries |
| `weights($start, $end)`, `weightRange($start, $end)` | Weigh-ins |
| `bodyBatteryReports($start, $end)` | Body Battery |
| `spO2Acclimation($date)` | Pulse ox and acclimation |
| `dailyHeartRate($date)` | Heart rate through the day |
| `wellnessActivities($from, $until)` | Wellness activities |

## FIT files

Garmin's personal API has no laps or per-second records. Garmin Connect's website has endpoints for them, but the personal API returns a 404. The activity's FIT file has both:

```php
use Mglaman\GarminConnectPersonalApi\Fit\Decoder;

$messages = Decoder::decode($garmin->activityFit($id), [Decoder::LAP, Decoder::RECORD]);
foreach ($messages[Decoder::LAP] ?? [] as $lap) {
    // Field 7 is the lap's total elapsed time, in milliseconds.
    echo $lap[7] / 1000, "\n";
}
```

Messages are keyed by field number, with values unscaled. Field numbers and scales are in Garmin's [FIT SDK profile](https://github.com/garmin/fit-javascript-sdk/blob/main/src/profile.js). The decoder reads number fields of the messages asked for, and skips strings, arrays, and developer fields. A record sent with a compressed timestamp gets its timestamp filled in.

`Decoder::decodeWithArrays()` also reads array fields. The exercise of a strength set is one, and `Exercise\ExerciseNames::key()` turns its numbers into Garmin Connect's key, like `SQUAT/GOBLET_SQUAT`:

```php
use Mglaman\GarminConnectPersonalApi\Exercise\ExerciseNames;

foreach (Decoder::decodeWithArrays($garmin->activityFit($id), [Decoder::SET])[Decoder::SET] ?? [] as $set) {
    // Field 5 is the set type, where 0 is rest.
    if (($set[5] ?? 0) === 0) {
        continue;
    }
    // Field 3 is reps, and field 4 is weight in sixteenths of a kilogram.
    printf("%s: %d x %.1f kg\n", ExerciseNames::key($set[7][0], $set[8][0] ?? null), $set[3] ?? 0, ($set[4] ?? 0) / 16);
}
```

## Exercise muscles

`Exercise\ExerciseMuscles::MUSCLES` lists the primary and secondary muscles of each strength exercise, keyed like `SQUAT/GOBLET_SQUAT`. It comes from the [Exercises.json](https://connect.garmin.com/web-data/exercises/Exercises.json) file Garmin Connect's website loads. To regenerate it:

```bash
php bin/exercise-muscles
```

## Exercise names

`Exercise\ExerciseNames` is generated from Garmin's FIT SDK profile and [Exercises.json](https://connect.garmin.com/web-data/exercises/Exercises.json). To regenerate it:

```bash
php bin/exercise-names profile.js exercises.json
```

## Development

```bash
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse --memory-limit=1G
vendor/bin/phpcs
```

## License

MIT
