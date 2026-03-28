<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// --- Routes for SITE 1 (Port 8000) ---
$router->get('/users1', 'UserController@getUsers1');    // Get all from Site 1
$router->post('/users1', 'UserController@addUser1');   // Add to Site 1
$router->get('/users1/{id}', 'UserController@show1');  // Get one from Site 1
$router->put('/users1/{id}', 'UserController@update1');
$router->delete('/users1/{id}', 'UserController@delete1');

// --- Routes for SITE 2 (Port 8001) ---
$router->get('/users2', 'UserController@getUsers2');    // Get all from Site 2
$router->post('/users2', 'UserController@addUser2');   // Add to Site 2
$router->get('/users2/{id}', 'UserController@show2');
$router->put('/users2/{id}', 'UserController@update2');
$router->delete('/users2/{id}', 'UserController@delete2');

// Existing simple routes (if you are still using them)
$router->get('/users', 'UserController@index');
$router->post('/users', 'UserController@add');