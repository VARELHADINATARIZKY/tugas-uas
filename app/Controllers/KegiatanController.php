<?php

class KegiatanController extends Controller
{
    private function auth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index()
    {
        $this->auth();
        $this->view('kegiatan/index');
    }

    public function create()
    {
        $this->auth();
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: /dashboard');
            exit;
        }
        $this->view('kegiatan/create');
    }

    public function store()
    {
        $this->auth();
        header('Location: /kegiatan');
    }

    public function edit()
    {
        $this->auth();
        $this->view('kegiatan/edit');
    }

    public function update()
    {
        $this->auth();
        header('Location: /kegiatan');
    }

    public function delete()
    {
        $this->auth();
        header('Location: /kegiatan');
    }

    public function approve()
    {
        $this->auth();
        header('Location: /kegiatan');
    }

    public function reject()
    {
        $this->auth();
        header('Location: /kegiatan');
    }
}