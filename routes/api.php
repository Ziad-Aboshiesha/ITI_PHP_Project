<?php

$router->add("GET", "/api/posts", "PostController@index");
$router->add("GET", "/api/posts/(\d+)", "PostController@show");

$router->add("POST", "/api/posts", "PostController@store", "AuthMiddleware");
$router->add("PUT", "/api/posts/(\d+)", "PostController@update", "AuthMiddleware");
$router->add("DELETE", "/api/posts/(\d+)", "PostController@destroy", "AuthMiddleware");