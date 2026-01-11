<?php

require_once __DIR__ . '/../Core/Database.php';

class BaseModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance(); // ini sekarang PDO
    }
}