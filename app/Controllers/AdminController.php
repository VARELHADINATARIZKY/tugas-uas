<?php

class AdminController extends Controller
{
    public function dashboard()
    {
        Auth::role('admin'); // 🔒 KHUSUS ADMIN
        $this->view('admin/dashboard');
    }
}