<?php

namespace App\Models;

use App\Database\Connection;
use PDO;

abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Connection::getConnection();
    }
}