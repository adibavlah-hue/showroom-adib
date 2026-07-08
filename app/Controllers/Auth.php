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
    $db = \Config\Database::connect();

    // 1. Cek apakah user ada di tabel 'users'
    $user = $db->table('users')->where('username', $username)->get()->getRowArray();

    if (!$user) {
        // Jika belum ada, daftar otomatis
        $role = ($username === 'admin') ? 'admin' : 'user';
        $dataBaru = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role
        ];
        $db->table('users')->insert($dataBaru);
        $user = $dataBaru; // Gunakan data ini untuk session
    } else {
        // Jika sudah ada,  cek password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah!');
        }
    }

    // 2. Set Session
    session()->set([
        'role'       => $user['role'],
        'isLoggedIn' => true
    ]);

    return ($user['role'] == 'admin') ? redirect()->to('/admin') : redirect()->to('/user');
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}