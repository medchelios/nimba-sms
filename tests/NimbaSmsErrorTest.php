<?php

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Tmoh\NimbaSms\Exceptions\ServerException;
use Tmoh\NimbaSms\Exceptions\TooManyRequestsException;
use Tmoh\NimbaSms\Exceptions\UnauthorizedException;
use Tmoh\NimbaSms\NimbaSmsClient;

function clientAnswering(Response $response): NimbaSmsClient
{
    $http = new Client(['handler' => HandlerStack::create(new MockHandler([$response]))]);

    return new NimbaSmsClient('https://api.nimbasms.com', 'Basic token', 30, $http);
}

it('maps HTTP errors to package exceptions', function (int $status, string $exception) {
    clientAnswering(new Response($status, [], '{"detail":"refused"}'))->post('/v1/messages', []);
})->with([
    [401, UnauthorizedException::class],
    [429, TooManyRequestsException::class],
    [500, ServerException::class],
])->throws(Exception::class, 'refused');

it('returns the body of an accepted message', function () {
    expect(clientAnswering(new Response(201, [], '{"messageid":"1"}'))->post('/v1/messages', []))
        ->toBe(['messageid' => '1']);
});
