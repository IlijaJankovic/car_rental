<?php
/*
require_once __DIR__ . '/vendor/autoload.php';

use App\Models\CustomerModel;
use App\Models\CarModel;
use App\Core\Db;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$model = new CommentModel(Db::getInstance());
var_dump($model->getAll());

$loader = new FilesystemLoader(
    __DIR__ . '\src\Views'
);
$twig = new Environment($loader);

$model = new CarModel(Db::getInstance());
$cars = $model->getAll();
//var_dump($cars);
$params = ['errorMessage' => "error"];
echo $twig->load('error.twig')->render($params);
*/

use App\Core\Router;
use App\Core\Request;

require_once __DIR__ . '/vendor/autoload.php';
$router = new Router();
$response = $router->route(new Request());
echo $response;
