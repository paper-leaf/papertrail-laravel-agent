<?php

use PaperLeaf\PaperTrailAgent\Http\Middleware\AuthenticateAgent;

// Lumen exposes its router as $app->router; Laravel binds it as 'router'.
$router = isset($this->app->router) ? $this->app->router : app('router');

// e.g. api/v1/papertrail/agent
$route_prefix = implode('/', [
    config('papertrail-agent.route.group_name', 'api'),
    config('papertrail-agent.route.api_version', 'v1'),
    config('papertrail-agent.route.prefix', 'papertrail/agent'),
]);

$middleware = [AuthenticateAgent::class];

// Lumen ships no throttle middleware, so routes are only rate limited on Laravel.
if (! str_contains(app()->version(), 'Lumen')) {
    $middleware[] = 'throttle:30,1';
}

$router->group([
    'prefix' => $route_prefix,
    'middleware' => $middleware,
], function ($router) {
    // 'Class@method' strings, because Lumen's router doesn't accept [Class::class, 'method'].
    $router->get('/status', [
        'uses' => '\PaperLeaf\PaperTrailAgent\Http\Controllers\AgentController@status',
    ]);

    $router->get('/overview', [
        'uses' => '\PaperLeaf\PaperTrailAgent\Http\Controllers\AgentController@overview',
    ]);

    $router->get('/dependencies', [
        'uses' => '\PaperLeaf\PaperTrailAgent\Http\Controllers\AgentController@dependencies',
    ]);
});
