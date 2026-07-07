<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController 
{
    public function index()
    {
        // Tampilkan halaman login
        return view('login');
    }

    public function login() 
{
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    // Cek database atau hardcode
    if ($username == 'admin' && $password == 'admin') {
        session()->set([
            'role'       => 'admin', // Pastikan ini string 'admin'
            'isLoggedIn' => true
        ]);
        return redirect()->to('/admin');
    } else {
        session()->set([
            'role'       => 'user',
            'isLoggedIn' => true
        ]);
        return redirect()->to('/user');
    }
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}