<?php

//From book : "(2016) Learning PHP 7 - Antonio Lopez"

namespace App\Models;

use PDO;

abstract class AbstractModel
{
    protected $db;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
}
