<?php

//From book : "(2016) Learning PHP 7 - Antonio Lopez"

namespace App\Core;

use PDO;
use App\Core\Config;

class Db
{
    private static $instance;
    private static function connect(): PDO
    {
        $dbConfig = Config::getInstance()->get('db');
        return new PDO(
            'mysql:host=localhost;dbname=rent_car',
            $dbConfig['user'],
            $dbConfig['password']
        );
    }
    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = self::connect();
        }
        return self::$instance;
    }
}
