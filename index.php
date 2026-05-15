<?php
ob_start();
session_start();

if (!defined('BASE_PATH')) {
    define('BASE_PATH', __DIR__);
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    define('BASE_URL', $protocol . $host . ($scriptDir === '' ? '' : $scriptDir));
    define('ASSETS_URL', BASE_URL . '/assets/');
    define('UPLOAD_URL', BASE_URL . '/uploads/');
    define('DEFAULT_IMAGE', 'default.jpg');
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/controllers/Controller.php';

$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);
$path = rtrim(str_replace('/projetphp', '', $path), '/');
if (empty($path)) $path = '/';

// First check for ?id= parameter for all detail pages
$id = null;
if (!empty($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
}

// Extract ID from URL for detail pages (URL path format like /restaurant/1)
if ($id === null) {
    if (preg_match('#^/destination/(\d+)$#', $path, $matches) || preg_match('#^/destination/(\d+)/#', $path, $matches)) {
        $id = $matches[1];
        $path = '/destination';
    } elseif (preg_match('#^/hotel/(\d+)$#', $path, $matches) || preg_match('#^/hotel/(\d+)/#', $path, $matches)) {
        $id = $matches[1];
        $path = '/hotel';
    } elseif (preg_match('#^/restaurant/(\d+)$#', $path, $matches) || preg_match('#^/restaurant/(\d+)/#', $path, $matches)) {
        $id = $matches[1];
        $path = '/restaurant';
    } elseif (preg_match('#^/transport/(\d+)$#', $path, $matches) || preg_match('#^/transport/(\d+)/#', $path, $matches)) {
        $id = $matches[1];
        $path = '/transport';
    } elseif (preg_match('#^/activity/(\d+)$#', $path, $matches) || preg_match('#^/activity/(\d+)/#', $path, $matches)) {
        $id = $matches[1];
        $path = '/activity';
    }
}

$routes = [
    '/' => ['controller' => 'HomeController', 'method' => 'index'],
    '/login' => ['controller' => 'AuthController', 'method' => 'loginForm'],
    '/login/submit' => ['controller' => 'AuthController', 'method' => 'login'],
    '/register' => ['controller' => 'AuthController', 'method' => 'registerForm'],
    '/register/submit' => ['controller' => 'AuthController', 'method' => 'register'],
    '/logout' => ['controller' => 'AuthController', 'method' => 'logout'],
    '/profile' => ['controller' => 'AuthController', 'method' => 'profile'],
    '/profile/update' => ['controller' => 'AuthController', 'method' => 'updateProfile'],
    '/profile/update-avatar' => ['controller' => 'AuthController', 'method' => 'updateAvatar'],
    '/my-tickets' => ['controller' => 'AuthController', 'method' => 'myTickets'],
    '/destinations' => ['controller' => 'DestinationController', 'method' => 'index'],
    '/destination' => ['controller' => 'DestinationController', 'method' => 'show'],
    '/hotels' => ['controller' => 'HotelController', 'method' => 'index'],
    '/hotel' => ['controller' => 'HotelController', 'method' => 'show'],
    '/restaurants' => ['controller' => 'RestaurantController', 'method' => 'index'],
    '/restaurant' => ['controller' => 'RestaurantController', 'method' => 'show'],
    '/transports' => ['controller' => 'TransportController', 'method' => 'index'],
    '/transport' => ['controller' => 'TransportController', 'method' => 'show'],
    '/activities' => ['controller' => 'ActivityController', 'method' => 'index'],
    '/activity' => ['controller' => 'ActivityController', 'method' => 'show'],
    '/budget-planner' => ['controller' => 'BudgetController', 'method' => 'index'],
    '/budget/generate' => ['controller' => 'BudgetController', 'method' => 'generate'],
     '/cart' => ['controller' => 'CartController', 'method' => 'index'],
    '/cart/add' => ['controller' => 'CartController', 'method' => 'add'],
    '/cart/remove' => ['controller' => 'CartController', 'method' => 'remove'],
    '/cart/clear' => ['controller' => 'CartController', 'method' => 'clear'],
    '/payment' => ['controller' => 'PaymentController', 'method' => 'index'],
    '/payment/process' => ['controller' => 'PaymentController', 'method' => 'process'],
    '/payment/confirmation' => ['controller' => 'PaymentController', 'method' => 'confirmation'],
    '/transport/ticket' => ['controller' => 'PaymentController', 'method' => 'transportTicket'],
    '/admin' => ['controller' => 'AdminController', 'method' => 'index'],
    '/admin/login' => ['controller' => 'AdminController', 'method' => 'loginForm'],
    '/admin/login/submit' => ['controller' => 'AdminController', 'method' => 'login'],
    '/admin/logout' => ['controller' => 'AdminController', 'method' => 'logout'],
    '/admin/destinations' => ['controller' => 'AdminController', 'method' => 'destinations'],
    '/admin/hotels' => ['controller' => 'AdminController', 'method' => 'hotels'],
    '/admin/restaurants' => ['controller' => 'AdminController', 'method' => 'restaurants'],
    '/admin/transports' => ['controller' => 'AdminController', 'method' => 'transports'],
    '/admin/activities' => ['controller' => 'AdminController', 'method' => 'activities'],
    '/admin/users' => ['controller' => 'AdminController', 'method' => 'users'],
    '/admin/create' => ['controller' => 'AdminController', 'method' => 'create'],
    '/admin/update' => ['controller' => 'AdminController', 'method' => 'update'],
    '/admin/delete' => ['controller' => 'AdminController', 'method' => 'delete'],
    '/admin/roomtype/create' => ['controller' => 'AdminController', 'method' => 'createRoomType'],
    '/admin/roomtype/delete' => ['controller' => 'AdminController', 'method' => 'deleteRoomType'],
];

if (isset($routes[$path])) {
    $route = $routes[$path];
    require_once __DIR__ . '/controllers/' . $route['controller'] . '.php';
    $controller = new $route['controller']();
    if ($id !== null) {
        $controller->{$route['method']}($id);
    } else {
        $controller->{$route['method']}();
    }
} else {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>404</title></head><body style="font-family:Arial;text-align:center;padding:50px;"><h1>404 - Page non trouvée</h1><a href="' . BASE_URL . '/">Retour à l\'accueil</a></body></html>';
}
ob_end_flush();
