<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('auth/authenticate', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Protected Routes
$routes->group('subjects', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'SubjectController::index');
    $routes->get('new', 'SubjectController::create'); // form
    $routes->post('create', 'SubjectController::store'); // action
    $routes->get('edit/(:num)', 'SubjectController::edit/$1');
    $routes->post('update/(:num)', 'SubjectController::update/$1');
    $routes->post('save_methods/(:num)', 'SubjectController::save_methods/$1');
    $routes->post('save_assessments/(:num)', 'SubjectController::save_assessments/$1');
    $routes->get('delete/(:num)', 'SubjectController::delete/$1');
});
