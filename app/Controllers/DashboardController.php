<?php

class DashboardController extends Controller
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // SATU-SATUNYA CEK LOGIN
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $this->view('dashboard/index', [
            'user' => $_SESSION['user']
        ]);
    }
}