<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

/**
 * USER ROUTES
 * These handle the data for tbluser in ddsbe/ddsbe2
 */
$router->get('/users', 'UserController@index');
$router->get('/users/{id}', 'UserController@show');
$router->post('/users', 'UserController@add');
$router->put('/users/{id}', 'UserController@update');
$router->patch('/users/{id}', 'UserController@update');
$router->delete('/users/{id}', 'UserController@delete');

/**
 * JOB ROUTES (New for Activity 6)
 * These handle the data for tbljob
 */
$router->get('/jobs', 'JobController@index');
$router->get('/jobs/{id}', 'JobController@show');