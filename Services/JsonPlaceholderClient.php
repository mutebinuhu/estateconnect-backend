<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

class JsonPlaceholderClient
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

    $delay = function (
        int $retries,
        ?ResponseInterface $response = null
    ): int {

        if ($response && $response->hasHeader('Retry-After')) {
            $retryAfter = $response->getHeaderLine('Retry-After');

            if (is_numeric($retryAfter)) {
                return (int) $retryAfter * 1000;
            }

            $retryTime = strtotime($retryAfter);

            if ($retryTime !== false) {
                return max(0, $retryTime - time()) * 1000;
            }
        }

        return 1000 * (2 ** ($retries - 1));
    };

    $stack->push(Middleware::retry($decider, $delay));
        $this->client = new Client([
            "base_uri"=>"https://jsonplaceholder.typicode.com/",
            'timeout' => 10,
            'connect_timeout' => 3,
            'handler' => $stack
        ]);
    }

    public function createPost(array $data): array
    {
        $response = $this->client->post("posts", [
            "headers"=>[
                "Accept"=>"application/json"
            ],
            "json"=>$data
        ]);

        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        
        return json_decode($body, true);
    }

    public function getPost(int $id):array
    {
        try {
            $response = $this->client->get("posts/{$id}");

            $data =  json_decode($response->getBody()->getContents(), true);
            if(!is_array($data))
                {
                    throw new RuntimeException("Invalid JSON");
                }
            if(json_last_error() !== JSON_ERROR_NONE)
                {
                    throw new RuntimeException("Invalid JSON");
                }
            return $data;
        } catch (ClientException $e) 
        {
            http_response_code(404);
            return[
                "error"=>"External Api rejected Our Request"
            ];
        } catch (ServerException $e)
        {
            return [
                "error"=>"External Api has faced a problem"
            ];
        }catch(ConnectException $e)
        {
            return [
                "error"=>"Can not connect to the External Api"
            ];
        }
    }
}