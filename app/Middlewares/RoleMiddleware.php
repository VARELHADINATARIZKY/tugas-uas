<?php
class RoleMiddleware {
    private $role;

    public function __construct($role) {
        $this->role = $role;
    }

    public function handle() {
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != $this->role) {
            die("Access Denied");
        }
    }
}
