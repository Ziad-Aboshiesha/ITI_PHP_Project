<?php

require_once __DIR__ . '/../core/JWT.php';
require_once __DIR__ . '/../core/Response.php';

class AuthMiddleware {
    public function __construct() {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            Response::json(false, null, "Unauthorized", 401);
        }

        $token = str_replace("Bearer ", "", $headers['Authorization']);
        $user = JWT::decode($token);

        if (!$user) {
            Response::json(false, null, "Invalid Token", 401);
        }

        $_SERVER['user'] = $user;
    }
}