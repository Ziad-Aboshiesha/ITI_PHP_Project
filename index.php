<?php

require_once 'core/Router.php';
require_once 'core/Response.php';

require_once 'controllers/PostController.php';
require_once 'middlewares/AuthMiddleware.php';
require_once 'models/Post.php';
require_once 'config/database.php';
require_once 'core/JWT.php';

$router = new Router();

require_once 'routes/api.php';

$uri = str_replace('/LAB2', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$method = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $method);