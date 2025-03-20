<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'api'], function () use ($router) {
    // AUTH USER
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
    $router->post('/login-face', 'AuthController@faceRecognition');
    $router->post('/logout', 'AuthController@logout');

    // EMPLOYEE
    $router->get('/employee', 'EmployeeController@index');
    $router->post('/employee/store', 'EmployeeController@store');
    $router->get('/employee/getById/{id}', 'EmployeeController@getById');
    $router->post('/employee/update', 'EmployeeController@update');
    $router->get('/employee/delete/{id}', 'EmployeeController@delete');

    // ROLE
    $router->get('/role', 'RoleController@index');
    $router->post('/role/store', 'RoleController@store');
    $router->get('/role/getById/{id}', 'RoleController@getById');
    $router->post('/role/update', 'RoleController@update');
    $router->get('/role/delete/{id}', 'RoleController@delete');


    // User
    $router->get('/user', 'UserController@index');
    $router->post('/user/store', 'UserController@store');
    $router->get('/user/getById/{id}', 'UserController@getById');
    $router->post('/user/update', 'UserController@update');
    $router->post('/user/update/face', 'UserController@descRiptor');
    $router->get('/user/delete/{id}', 'UserController@delete');
    $router->get('/user/dashboard', 'UserController@dashboard');
    $router->post('/user/activity', 'UserController@activity');
    $router->get('/activity', 'UserController@activityIndex');

    // Main menu
    $router->get('/menu', 'SetingController@index');
    $router->post('/menu/update', 'SetingController@update');
    // $router->get('/user/getById/{id}', 'SetingController@getById');



    // PRODUCT
    $router->get('/product', 'ProductController@index');
    $router->get('/product/{id}', 'ProductController@getById');
    $router->post('/product/store', 'ProductController@store');
    $router->post('/product/update', 'ProductController@update');
    $router->get('/product/delete/{id}', 'ProductController@delete');

});
