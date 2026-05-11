<?php
// routes/web.php

$routes = [
    ''           => ['PageController', 'dashboard'],
    'dashboard'  => ['PageController', 'dashboard'],
    'analytics'  => ['PageController', 'analytics'],
    'hospitals'  => ['PageController', 'hospitals'],
    'top'        => ['PageController', 'top'],
    'regional'   => ['PageController', 'regional'],
    'insights'   => ['PageController', 'insights'],
    'comparison' => ['PageController', 'comparison'],
    'reports'    => ['PageController', 'reports'],
    'settings'   => ['PageController', 'settings'],
    // API routes
    'api/kpi'        => ['ApiController', 'kpi'],
    'api/charts'     => ['ApiController', 'charts'],
    'api/hospitals'  => ['ApiController', 'hospitals'],
    'api/top10'      => ['ApiController', 'top10'],
    'api/map'        => ['ApiController', 'map'],
    'api/insights'   => ['ApiController', 'insights'],
    'api/filters'    => ['ApiController', 'filters'],
    'api/comparison' => ['ApiController', 'comparison'],
    'api/hospital'   => ['ApiController', 'hospitalDetail'],
];

function dispatch(string $uri): void {
    global $routes;
    require_once __DIR__.'/../config/database.php';
    require_once __DIR__.'/../config/app.php';
    require_once __DIR__.'/../app/helpers/QueryHelper.php';
    require_once __DIR__.'/../app/helpers/MockData.php';
    require_once __DIR__.'/../app/Models/HospitalModel.php';
    require_once __DIR__.'/../app/Controllers/PageController.php';
    require_once __DIR__.'/../app/Controllers/Apicontroller.php';

    $path = trim(parse_url($uri, PHP_URL_PATH), '/');
    // Strip APP_BASE prefix
    if (APP_BASE && str_starts_with($path, ltrim(APP_BASE,'/'))) {
        $path = ltrim(substr($path, strlen(ltrim(APP_BASE,'/'))), '/');
    }

    $route = $routes[$path] ?? null;
    if (!$route) {
        // 404
        http_response_code(404);
        echo '<h1>404 Not Found</h1>';
        return;
    }
    [$class, $method] = $route;
    (new $class())->$method();
}