<?php

class JWT {
    private static $secret = "Very_Secret_Key";

    public static function encode($payload) {
        return base64_encode(json_encode($payload));
    }

    public static function decode($token) {
        return json_decode(base64_decode($token), true);
    }
}