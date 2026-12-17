<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\PortfolioController;
use App\Core\Router;

$router = new Router($database);
$router->get('/', [PortfolioController::class, 'index']);
$router->get('/admin', [AdminController::class, 'index']);
$router->post('/admin/login', [AdminController::class, 'login']);
$router->post('/admin/logout', [AdminController::class, 'logout']);
$router->post('/admin/videos/save', [AdminController::class, 'saveVideo']);
$router->post('/admin/videos/delete', [AdminController::class, 'deleteVideo']);

return $router;
