<?php

namespace App\Controllers;

use App\Models\KendaraanModel;

class AdminController extends BaseController
{
    public function index()
{
    $model = new \App\Models\KendaraanModel();
    $data['kendaraan'] = $model->findAll();
    return view('admin_dashboard', $data); // Mengarah ke admin_dashboard.php
}

    public function store()
    {
        $model = new KendaraanModel();
        
        // Ambil file foto
        $file = $this->request->getFile('foto');
        
        // Cek apakah file valid
        if ($file->isValid() && !$file->hasMoved()) {
            // Generate nama file acak agar tidak terjadi duplikasi
            $newName = $file->getRandomName();
            // Pindahkan ke folder public/uploads
            $file->move('uploads', $newName);
            
            // Simpan data ke database
            $model->save([
                'nama'      => $this->request->getPost('nama'),
                'harga'     => $this->request->getPost('harga'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'foto'      => $newName
            ]);
        }
        
        return redirect()->to('/admin')->with('success', 'Data berhasil ditambahkan');
    }

    public function hapus($id)
    {
        $model = new KendaraanModel();
        // Hapus data berdasarkan ID
        $model->delete($id);
        
        return redirect()->to('/admin')->with('success', 'Data berhasil dihapus');
    }
}