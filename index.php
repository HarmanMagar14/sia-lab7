<?php
require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

require __DIR__ .'/config/database.php';


use App\Models\CatModel;
use App\Controllers\CatsController;


$router = new \Bramus\Router\Router();

$router->get('/', function() {
    echo "Welcome to the AUF SIA API Platform";
});

$db = getConnection();
$catModel = new CatModel($db);
$catsController = new CatsController($catModel);

$router->mount('/cats', function() use ($router, $catsController) {
    $router->get('/', [$catsController, 'index']);
    $router->get('/{id}', [$catsController, 'show']);
    $router->post('/', [$catsController, 'store']);
    $router->put('/{id}', [$catsController, 'update']);
    $router->delete('/{id}', [$catsController, 'destroy']);
});

$router->run();