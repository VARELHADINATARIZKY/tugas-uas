<?php

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel
{
    protected $table = 'users';

    public function findByUsername($username)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1"
        );
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}