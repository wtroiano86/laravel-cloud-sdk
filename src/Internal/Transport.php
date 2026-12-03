<?php

declare(strict_types=1);

namespace WTroiano\Cloud\Internal;

use GuzzleHttp\ClientInterface;
use InvalidArgumentException;
use SensitiveParameter;
use WTroiano\Cloud\ApiException;
use WTroiano\Cloud\AvatarUpload;
use WTroiano\Cloud\Omitted;
use WTroiano\Cloud\Response;

/** @internal */
final readonly class Transport
{
    public function __construct(
        #[SensitiveParameter] private string $token,
        private ClientInterface $http,
    ) {
        if (mb_trim($token) === '') {
            throw new InvalidArgumentException('Supply a Cloud access token.');
        }
    }

    public static function segment(string $value): string
    {
        if (in_array($value, ['', '.', '..'], true)) {
            throw new InvalidArgumentException('Supply a nonempty Cloud path identifier.');
        }

        return rawurlencode($value);
    }

    /**
     * @param  array<string,scalar|list<scalar>|Omitted|null>  $query
     * @param  array<string,scalar|null>  $headers
     * @return Response<mixed>
     */
    public function request(string $method, string $path, array $query, array $headers, mixed $body): Response
    {
        $pairs = [];
        foreach ($query as $key => $values) {
            foreach (is_array($values) ? $values : [$values] as $value) {
                if ($value !== null && $value !== Omitted::Value) {
                    $encoded = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
                    $pairs[] = rawurlencode($key).'='.rawurlencode($encoded);
                }
            }
        }

        $headers = array_filter($headers, static fn (mixed $value): bool => $value !== null);
        $headers['Authorization'] = 'Bearer '.$this->token;
        $headers['Accept'] = 'application/vnd.api+json, application/json';
        $request = [
            'query' => implode('&', $pairs),
            'http_errors' => false,
            'allow_redirects' => false,
            'timeout' => 30,
        ];
        if ($body instanceof AvatarUpload) {
            $request['multipart'] = [[
                'name' => 'avatar',
                'contents' => $body->contents,
                'filename' => $body->filename,
            ]];
        } elseif ($body !== Omitted::Value) {
            $headers['Content-Type'] = 'application/json';
            $request['body'] = json_encode($body, JSON_THROW_ON_ERROR);
        }

        $request['headers'] = array_map(strval(...), $headers);
        $response = $this->http->request($method, 'https://cloud.laravel.com/api'.$path, $request);
        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            throw new ApiException($response);
        }

        return new Response($response);
    }
}
