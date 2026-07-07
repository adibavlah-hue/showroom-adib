<?php

namespace App\Controllers;

use App\Models\KendaraanModel;

class KendaraanController extends BaseController
{
    protected $kendaraanModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanModel();
    }

    public function index()
    {
        $data['kendaraan'] = $this->kendaraanModel->findAll();
        // Menampilkan view berdasarkan role (bisa dikondisikan di sini)
        return view('dashboard', $data);
    }

    public function simpan()
    {
        $file = $this->request->getFile('foto');
        $namaFoto = $file->getRandomName();
        $file->move('uploads', $namaFoto);

        $this->kendaraanModel->save([
            'nama'      => $this->request->getPost('nama'),
            'harga'     => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto'      => $namaFoto
        ]);

        return redirect()->to('/admin');
    }

    public function hapus($id)
    {
        $this->kendaraanModel->delete($id);
        return redirect()->to('/admin');
    }
}