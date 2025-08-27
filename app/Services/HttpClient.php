<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class HttpClient
{
    private Client $client;

    public function __construct(array $config = [])
    {
        $defaults = [
            'timeout' => 10.0,
            'http_errors' => false,
            'headers' => [
                'User-Agent' => 'SEO-Thing/1.0 (+https://pentecost.ai)'
            ]
        ];
        $this->client = new Client(array_replace($defaults, $config));
    }

    public function get(string $url, array $options = []): array
    {
        try {
            $res = $this->client->get($url, $options);
            return [
                'status' => $res->getStatusCode(),
                'headers' => $res->getHeaders(),
                'body' => (string)$res->getBody(),
            ];
        } catch (GuzzleException $e) {
            return ['status' => 0, 'error' => $e->getMessage()];
        }
    }
}
