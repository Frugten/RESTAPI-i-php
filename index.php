<?php
require_once __DIR__ . '/../src/Router.php';

header("Content-Type: application/json");

$router = new Router();

$router->get('/users', 'UserController@index');
$router->post('/users', 'UserController@store');

$router->run();
