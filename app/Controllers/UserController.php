<?php

namespace App\Controllers;

use App\Models\KendaraanModel;

class UserController extends BaseController
{
    public function index()
    {
        $model = new \App\Models\KendaraanModel();
    $data['kendaraan'] = $model->findAll();
    return view('dashboard', $data);
    }
}