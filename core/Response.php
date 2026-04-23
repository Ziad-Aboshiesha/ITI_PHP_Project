<?php

class Response {
    public static function json($success, $data = null, $message = "", $status = 200) {
        http_response_code($status);
        echo json_encode([
            "success" => $success,
            "data" => $data,
            "message" => $message
        ]);
        exit;
    }

    public static function error($message, $errors = [], $status = 422) {
        http_response_code($status);
        echo json_encode([
            "success" => false,
            "message" => $message,
            "errors" => $errors
        ]);
        exit;
    }
}