<?php

use flight\net\Router;
use app\controllers\LoginController;
use app\controllers\RegisterController;
use app\middlewares\SecurityHeadersMiddleware;
use app\controllers\MessageController;
use app\controllers\PagesController;

$router->group('', function (Router $router) {

    $router->get('/', function () {
        Flight::redirect('/login');
    });

    $router->get('/login',  [LoginController::class, 'index']);
    $router->post('/login', [LoginController::class, 'authenticate']);

    $router->get('/register',  [RegisterController::class, 'index']);
    $router->post('/register', [RegisterController::class, 'store']);

    $router->post('/auto-login', [LoginController::class, 'autoLoginByEmail']);


    $router->get('/logout', [LoginController::class, 'logout']);

}, [SecurityHeadersMiddleware::class]);

Flight::route('GET /messages', [\app\controllers\MessageController::class, 'index']);
Flight::route('POST /messages/send', [\app\controllers\MessageController::class, 'send']);

Flight::route('/dashboard', function () {
    PagesController::page('dashboard');
});

Flight::route('/users', function () {
    PagesController::page('users');
});

Flight::route('/analytics', function () {
    PagesController::page('analytics');
});

Flight::route('/calendar', function () {
    PagesController::page('calendar');
});

Flight::route('/elements-alerts', function () {
    PagesController::page('elements-alerts');
});

Flight::route('/elements-badges', function () {
    PagesController::page('elements-badges');
});

Flight::route('/elements-buttons', function () {
    PagesController::page('elements-buttons');
});

Flight::route('/elements-cards', function () {
    PagesController::page('elements-cards');
});

Flight::route('/elements-forms', function () {
    PagesController::page('elements-forms');
});

Flight::route('/elements-modals', function () {
    PagesController::page('elements-modals');
});

Flight::route('/elements-tables', function () {
    PagesController::page('elements-tables');
});

Flight::route('/elements', function () {
    PagesController::page('elements');
});

Flight::route('/files', function () {
    PagesController::page('files');
});

Flight::route('/forms', function () {
    PagesController::page('forms');
});

Flight::route('/help', function () {
    PagesController::page('help');
});

Flight::route('/messages', function () {
    PagesController::page('messages');
});

Flight::route('/orders', function () {
    PagesController::page('orders');
});

Flight::route('/products', function () {
    PagesController::page('products');
});

Flight::route('/reports', function () {
    PagesController::page('reports');
});

Flight::route('/security', function () {
    PagesController::page('security');
});

Flight::route('/settings', function () {
    PagesController::page('settings');
});
