<?php

namespace App\Config;

class Config
{
    private static $settings = [];

    private static function load()
    {
        if (empty(self::$settings)) {
            self::$settings = require __DIR__ . '/../../config/config.php';
        }
    }
    
    public static function getDatabase()
    {
        self::load();
        return [
            'host' => self::$settings['db_host'],
            'dbname' => self::$settings['db_name'],
            'user' => self::$settings['db_user'],
            'password' => self::$settings['db_password'],
            'charset' => self::$settings['db_charset']
        ];
    }
}