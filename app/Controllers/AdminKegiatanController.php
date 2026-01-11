<?php

class AdminKegiatanController extends Controller
{
    public function index()
    {
        Auth::role('admin');
        $this->view('admin/kegiatan');
    }
}