<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use Mglaman\GarminConnectPersonalApi\Client;
use Mglaman\GarminConnectPersonalApi\Exception\ApiException;
use Mglaman\GarminConnectPersonalApi\Exception\InvalidApiKeyException;
use Mglaman\GarminConnectPersonalApi\Exception\UnexpectedResponseException;
use Mglaman\GarminConnectPersonalApi\Model\SummarizedActivity;
use Mglaman\GarminConnectPersonalApi\Token\AccessToken;
use Mglaman\GarminConnectPersonalApi\Token\InMemoryTokenStore;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

#[CoversClass(Client::class)]
#[CoversClass(AccessToken::class)]
#[CoversClass(InMemoryTokenStore::class)]
final class ClientTest extends TestCase
{
    private const int NOW = 1_800_000_000;

    private MockHandler $mockHandler;

    /**
     * @var list<RequestInterface>
     */
    private array $requests = [];

    private InMemoryTokenStore $tokens;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockHandler = new MockHandler();
        $this->tokens = new InMemoryTokenStore();
    }

    public function testTradesTheApiKeyForATokenOnce(): void
    {
        $this->mockHandler->append(
            new Response(200, ['Content-Type' => 'text/plain'], $this->jwt(['exp' => self::NOW + 86400])),
            new Response(200, [], '{"displayName": "mglaman"}'),
            new Response(200, [], '{"displayName": "mglaman"}'),
        );
        $client = $this->client();

        $client->userSettings();
        $client->userSettings();

        self::assertCount(3, $this->requests, 'The token is traded once and reused.');
        $exchange = $this->requests[0];
        self::assertSame('POST', $exchange->getMethod());
        self::assertSame(
            'https://personal.connectapi.garmin.com/personalapitoken-service/personal-api/personal-api-key/token',
            (string) $exchange->getUri(),
        );
        self::assertSame('ApiKey personal-key', $exchange->getHeaderLine('Authorization'));
        $token = $this->jwt(['exp' => self::NOW + 86400]);
        self::assertSame('Bearer ' . $token, $this->requests[1]->getHeaderLine('Authorization'));
        self::assertSame(self::NOW + 86400, $this->tokens->get()?->expires);
    }

    public function testRenewsATokenAboutToExpire(): void
    {
        // Within the minute before it expires, so a request could outlive it.
        $this->tokens->set(new AccessToken('old', self::NOW + 30));
        $this->mockHandler->append(
            new Response(200, [], $this->jwt(['exp' => self::NOW + 86400.5])),
            new Response(200, [], '{}'),
        );

        $this->client()->userSettings();

        self::assertSame('POST', $this->requests[0]->getMethod());
        self::assertSame(self::NOW + 86400, $this->tokens->get()?->expires, 'A decimal exp is accepted.');
    }

    public function testKeepsAValidToken(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(new Response(200, [], '{}'));

        $this->client()->userSettings();

        self::assertCount(1, $this->requests);
        self::assertSame('Bearer stored', $this->requests[0]->getHeaderLine('Authorization'));
    }

    public function testFallsBackToGarminsTokenLifetime(): void
    {
        $this->mockHandler->append(new Response(200, [], 'not-a-jwt'));

        self::assertSame(self::NOW + 86400, $this->client()->accessToken()->expires);
    }

    public function testRefusesAnEmptyApiKeyWithoutAskingGarmin(): void
    {
        try {
            $this->client('')->accessToken();
            self::fail('No exception was thrown.');
        } catch (InvalidApiKeyException) {
        }
        self::assertSame([], $this->requests);
    }

    public function testExplainsARefusedApiKey(): void
    {
        $this->mockHandler->append(new Response(401));

        $this->expectException(InvalidApiKeyException::class);
        $this->expectExceptionCode(401);
        $this->expectExceptionMessage('It may have expired or been deleted.');
        $this->client()->accessToken();
    }

    public function testRejectsAnEmptyToken(): void
    {
        $this->mockHandler->append(new Response(200, [], ''));

        $this->expectException(UnexpectedResponseException::class);
        $this->client()->accessToken();
    }

    public function testThrowsOnAnErrorStatus(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(new Response(404));

        $this->expectException(ApiException::class);
        $this->expectExceptionCode(404);
        $this->client()->activity(1);
    }

    public function testThrowsOnABodyThatIsNotJson(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(new Response(200, [], '<html>'));

        $this->expectException(UnexpectedResponseException::class);
        $this->client()->activity(1);
    }

    public function testReadsAnEmptyBodyAsNoData(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(new Response(204), new Response(200, [], ''));
        $client = $this->client();

        self::assertSame([], $client->activityWorkouts(1));
        self::assertNull($client->dailySleep('2026-12-01')->calendarDate);
    }

    public function testBuildsQueriesTheWayGarminReadsThem(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(
            new Response(200, [], '{}'),
            new Response(200, [], '[]'),
            new Response(200, [], '[]'),
        );
        $client = $this->client();

        $client->weightRange(new \DateTimeImmutable('2026-05-01'), '2026-10-29', includeAll: true);
        $client->maxMet('2026-05-01', '2026-10-29', ['RUNNING', 'CYCLING']);
        $client->bodyBatteryReports('2026-05-01', '2026-10-29');

        self::assertSame(
            'https://personal.connectapi.garmin.com/weight-service/weight/range/2026-05-01/2026-10-29?includeAll=true',
            (string) $this->requests[0]->getUri(),
        );
        self::assertSame('sport=RUNNING&sport=CYCLING', $this->requests[1]->getUri()->getQuery());
        self::assertSame(
            'startDate=2026-05-01&endDate=2026-10-29',
            $this->requests[2]->getUri()->getQuery(),
            'Null parameters are left out.',
        );
    }

    public function testUsesTheBaseUrlForChina(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(new Response(200, [], '{}'));

        $this->client(baseUrl: Client::BASE_URL_CHINA)->userSettings();

        self::assertSame('personal.connectapi.garmin.cn', $this->requests[0]->getUri()->getHost());
    }

    public function testPagesThroughActivities(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        // A full page means there may be more, so a second page is asked for.
        $page = array_fill(0, 100, ['activityId' => 1, 'activityName' => 'Kenosha - Base']);
        $this->mockHandler->append(
            new Response(200, [], (string) json_encode($page)),
            new Response(200, [], (string) json_encode([['activityId' => 2]])),
        );

        $activities = $this->client()->activitiesBetween('2026-05-01', '2026-10-29', 'running');

        self::assertCount(101, $activities);
        self::assertContainsOnlyInstancesOf(SummarizedActivity::class, $activities);
        self::assertSame(2, $activities[100]->activityId);
        self::assertCount(2, $this->requests);
        parse_str($this->requests[0]->getUri()->getQuery(), $first);
        parse_str($this->requests[1]->getUri()->getQuery(), $second);
        self::assertSame([
            'activityType' => 'running',
            'startDate' => '2026-05-01',
            'endDate' => '2026-10-29',
            'start' => '0',
            'limit' => '100',
        ], $first);
        self::assertSame('100', $second['start']);
    }

    public function testStopsPagingAtTheMaximum(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $page = (string) json_encode(array_fill(0, 100, ['activityId' => 1]));
        $this->mockHandler->append(new Response(200, [], $page), new Response(200, [], $page));

        self::assertCount(200, $this->client()->activitiesBetween('2026-05-01', '2026-10-29', max: 200));
        self::assertCount(2, $this->requests);
    }

    public function testExtractsTheFitFileFromTheDownload(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(new Response(200, ['Content-Type' => 'application/x-zip-compressed'], $this->zip([
            'notes.txt' => 'not this one',
            '21234567890_ACTIVITY.fit' => 'fit bytes',
        ])));

        self::assertSame('fit bytes', $this->client()->activityFit(21234567890));
        self::assertSame(
            '/download-service/files/activity/21234567890',
            $this->requests[0]->getUri()->getPath(),
        );
    }

    public function testRejectsADownloadWithoutAFitFile(): void
    {
        $this->tokens->set(new AccessToken('stored', self::NOW + 3600));
        $this->mockHandler->append(
            new Response(200, [], $this->zip(['notes.txt' => 'no fit'])),
            new Response(200, [], 'not a zip'),
        );
        $client = $this->client();

        foreach (['has no FIT file', 'not send the activity file as a zip'] as $message) {
            try {
                $client->activityFit(1);
                self::fail('No exception was thrown.');
            } catch (UnexpectedResponseException $e) {
                self::assertStringContainsString($message, $e->getMessage());
            }
        }
    }

    private function client(string $apiKey = 'personal-key', string $baseUrl = Client::BASE_URL): Client
    {
        $stack = HandlerStack::create($this->mockHandler);
        $stack->push(Middleware::mapRequest(function (RequestInterface $request): RequestInterface {
            $this->requests[] = $request;
            return $request;
        }));
        return new Client(
            new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
            new HttpFactory(),
            $apiKey,
            $this->tokens,
            new FrozenClock(self::NOW),
            $baseUrl,
        );
    }

    /**
     * @param array<string, int|float> $claims
     */
    private function jwt(array $claims): string
    {
        $encode = static fn (string $json): string => rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        return $encode('{"alg":"RS256"}') . '.' . $encode((string) json_encode($claims)) . '.signature';
    }

    /**
     * @param array<string, string> $files
     */
    private function zip(array $files): string
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'garmin_test');
        $zip = new \ZipArchive();
        $zip->open($path, \ZipArchive::OVERWRITE);
        foreach ($files as $name => $contents) {
            $zip->addFromString($name, $contents);
        }
        $zip->close();
        $bytes = (string) file_get_contents($path);
        unlink($path);
        return $bytes;
    }
}
