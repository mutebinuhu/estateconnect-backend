<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Exception\ConnectException;

class RetryTestClient
{
    private Client $client;

    public function __construct()
    {
        $stack = HandlerStack::create();

        $decider = function (
            int $retries,
            RequestInterface $request,
            ?ResponseInterface $response = null,
            ?\Throwable $exception = null
        ): bool {

            if ($retries >= 3) {
                return false;
            }

            if ($exception instanceof ConnectException) {
                return true;
            }

            if ($response && in_array(
                $response->getStatusCode(),
                [429, 500, 502, 503, 504],
                true
            )) {
                return true;
            }

            return false;
        };

        $delay = function (int $retries): int {
            return 1000 * (2 ** ($retries - 1));
        };

        $stack->push(Middleware::retry($decider, $delay));

        $this->client = new Client([
            'base_uri' => 'http://localhost:8882/',
            'timeout' => 10,
            'connect_timeout' => 3,
            'handler' => $stack
        ]);
    }

    public function testRetry(): array
    {
        $response = $this->client->get('retry-test.php');

        return json_decode(
            $response->getBody()->getContents(),
            true
        );
    }
}