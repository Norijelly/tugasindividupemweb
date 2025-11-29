<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookModel; // Impor Model Buku
use App\Models\PeminjamModel; //

class DataController extends BaseController
{
    public function dataBuku()
    {
        $bookModel = new BookModel();
        $data['buku'] = $bookModel->findAll(); 
        
        echo view('layout/v_head');
        echo view('admin/data/v_data_buku', $data); 
        echo view('layout/v_footer');
    }

    // A. Menampilkan Form Tambah Data
    public function addBuku()
    {
        $data['title'] = "Tambah Data Buku";
        
        echo view('layout/v_head');
        // PASTIKAN NAMA VIEW SUDAH BENAR: v_data_add_buku
        echo view('admin/data/v_add_buku', $data);
        echo view('layout/v_footer');
    }

    // B. Menyimpan Data dari Form (Diakses dengan POST)
// File: DataController.php

// File: DataController.php (Metode saveBuku)

    public function saveBuku()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->to('/data-buku/add');
        }

        $bookModel = new \App\Models\BookModel();
        
        // PASTIKAN ARRAY DATA SUDAH LENGKAP DENGAN 'nomor_buku'
        $data = [
            'nomor_buku' => $this->request->getPost('nomor_buku'), // <--- TAMBAH INI
            'judul'     => $this->request->getPost('judul'),
            'penulis'   => $this->request->getPost('penulis'),
            'penerbit'  => $this->request->getPost('penerbit'),
            'tahun'     => $this->request->getPost('tahun'),
            'stok'      => $this->request->getPost('stok'),
        ];

        // Lakukan Validasi Sederhana
        // PASTIKAN VALIDASI JUGA MENGECEK 'nomor_buku'
        if (empty($data['nomor_buku']) || empty($data['judul']) || empty($data['penulis']) || empty($data['penerbit']) || empty($data['tahun']) || empty($data['stok'])) {
            session()->setFlashdata('error', 'Semua kolom wajib diisi. Silakan coba lagi.');
            return redirect()->back()->withInput();
        }
        
        // 3. Simpan data ke database
        if ($bookModel->insert($data)) { 
            // BLOCK INI HANYA DIJALANKAN JIKA INSERT SUKSES
            session()->setFlashdata('success', 'Data buku **' . $data['judul'] . '** berhasil ditambahkan.');
            return redirect()->to('/data-buku'); 
        } 
        else {
            // BLOCK INI DIJALANKAN JIKA INSERT GAGAL (karena DB error)
            session()->setFlashdata('error', 'Gagal menyimpan data. Kemungkinan masalah pada struktur database (kolom ID atau nama kolom).');
            return redirect()->back()->withInput();
        }
    }    

// C. Menghapus Data
    public function deleteBuku($id = null)
    {
        $bookModel = new BookModel();
        
        if ($bookModel->delete($id)) {
            session()->setFlashdata('success', 'Data buku berhasil dihapus.');
            return redirect()->to('/data-buku');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data buku.');
            return redirect()->to('/data-buku');
        }
    }

    // File: DataController.php (Tambahkan 2 method ini)

    // D. Menampilkan Form Edit Data
    public function editBuku($id = null)
    {
        $bookModel = new \App\Models\BookModel();
        $dataBuku = $bookModel->find($id); // Ambil data buku berdasarkan ID

        if (empty($dataBuku)) {
            session()->setFlashdata('error', 'Data buku tidak ditemukan.');
            return redirect()->to('/data-buku');
        }

        $data = [
            'title' => 'Edit Data Buku',
            'buku'  => $dataBuku
        ];

        echo view('layout/v_head');
        // Kita perlu membuat file view ini: v_data_edit_buku.php
        echo view('admin/data/v_data_edit_buku', $data); 
        echo view('layout/v_footer');
    }

    // E. Menyimpan Data yang Telah Diedit
    public function updateBuku($id = null)
    {
        if ($this->request->getMethod() !== 'post' || $id === null) {
            return redirect()->to('/data-buku');
        }

        $bookModel = new \App\Models\BookModel();
        
        $data = [
            'nomor_buku' => $this->request->getPost('nomor_buku'),
            'judul'     => $this->request->getPost('judul'),
            'penulis'   => $this->request->getPost('penulis'),
            'penerbit'  => $this->request->getPost('penerbit'),
            'tahun'     => $this->request->getPost('tahun'),
            'stok'      => $this->request->getPost('stok'),
        ];
        
        // Periksa validasi sederhana
        if (empty($data['judul']) || empty($data['penulis']) || empty($data['penerbit']) || empty($data['tahun']) || empty($data['stok'])) {
            session()->setFlashdata('error', 'Semua kolom wajib diisi.');
            return redirect()->back()->withInput();
        }
        
        // Update data berdasarkan ID. update() membutuhkan ID sebagai parameter pertama.
        if ($bookModel->update($id, $data)) {
            session()->setFlashdata('success', 'Data buku **' . $data['judul'] . '** berhasil diperbarui.');
            return redirect()->to('/data-buku');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui data.');
            return redirect()->back()->withInput();
        }
    }


    // 1. READ: Menampilkan Daftar Peminjam
    public function dataPeminjam()
    {
        $peminjamModel = new PeminjamModel();
        
        // Mengambil semua data dari tabel peminjam
        $data['peminjam'] = $peminjamModel->findAll(); 
        $data['title'] = 'Data Peminjam'; 

        echo view('layout/v_head', $data);
        echo view('admin/data/v_data_peminjam', $data); 
        echo view('layout/v_footer');
    }

    // 2. CREATE (Step 1): Menampilkan Form Tambah Peminjam
    public function addPeminjam()
    {
        $data['title'] = "Tambah Data Peminjam";
        
        echo view('layout/v_head', $data);
        // Kita akan membuat file view ini di langkah berikutnya
        echo view('admin/data/v_add_peminjam', $data); 
        echo view('layout/v_footer');
    }

    // 3. CREATE (Step 2): Menyimpan Data Peminjam
    public function savePeminjam()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->to('/data-peminjam/add');
        }

        $peminjamModel = new \App\Models\PeminjamModel();
        
        // SINKRONKAN DENGAN KOLOM BARU DI SQL
        $data = [
            'nim'           => $this->request->getPost('nim'),
            'nama'          => $this->request->getPost('nama'),
            'status'        => $this->request->getPost('status'), // Dropdown
            'kelas'         => $this->request->getPost('kelas'),
            'prodi'         => $this->request->getPost('prodi'),
            'nomor_hp'      => $this->request->getPost('nomor_hp'),
        ];
        
        // Validasi sederhana
        if (empty($data['nim']) || empty($data['nama']) || empty($data['status'])) {
            session()->setFlashdata('error', 'Kolom NIM, Nama, dan Status wajib diisi.');
            return redirect()->back()->withInput();
        }
        
        if ($peminjamModel->insert($data)) { 
            session()->setFlashdata('success', 'Data peminjam **' . $data['nama'] . '** berhasil ditambahkan.');
            return redirect()->to('/data-peminjam'); 
        } else {
            session()->setFlashdata('error', 'Gagal menyimpan data peminjam. Cek koneksi dan struktur DB.');
            return redirect()->back()->withInput();
        }
    }

    // 4. DELETE: Menghapus Data Peminjam
    public function deletePeminjam($id = null)
    {
        $peminjamModel = new PeminjamModel();
        
        if ($peminjamModel->delete($id)) {
            session()->setFlashdata('success', 'Data peminjam berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data peminjam.');
        }
        return redirect()->to('/data-peminjam');
    }

    // File: DataController.php

    // 5. Menampilkan Form Edit Data Peminjam (mengambil data lama)
    public function editPeminjam($id = null)
    {
        $peminjamModel = new \App\Models\PeminjamModel();
        
        // Cari data peminjam berdasarkan ID
        $data['peminjam'] = $peminjamModel->find($id);

        if (empty($data['peminjam'])) {
            session()->setFlashdata('error', 'Data peminjam tidak ditemukan.');
            return redirect()->to('/data-peminjam');
        }

        $data['title'] = "Edit Data Peminjam";
        
        echo view('layout/v_head', $data);
        // Memanggil View Edit
        echo view('admin/data/v_edit_peminjam', $data); 
        echo view('layout/v_footer');
    }

    // File: DataController.php

    // 6. Menyimpan Data Peminjam yang Telah Diedit
    public function updatePeminjam($id = null)
    {
        if ($this->request->getMethod() !== 'post' || $id === null) {
            return redirect()->to('/data-peminjam');
        }

        $peminjamModel = new \App\Models\PeminjamModel();
        
        // Ambil data yang dikirim dari form
        $data = [
            'nim'           => $this->request->getPost('nim'),
            'nama'          => $this->request->getPost('nama'),
            'status'        => $this->request->getPost('status'),
            'kelas'         => $this->request->getPost('kelas'),
            'prodi'         => $this->request->getPost('prodi'),
            'nomor_hp'      => $this->request->getPost('nomor_hp'),
        ];
        
        // Periksa validasi sederhana
        if (empty($data['nim']) || empty($data['nama']) || empty($data['status'])) {
            session()->setFlashdata('error', 'NIM, Nama, dan Status wajib diisi.');
            return redirect()->back()->withInput();
        }
        
        // Update data berdasarkan ID.
        if ($peminjamModel->update($id, $data)) {
            session()->setFlashdata('success', 'Data peminjam **' . $data['nama'] . '** berhasil diperbarui.');
            return redirect()->to('/data-peminjam'); 
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui data peminjam. Cek koneksi database.');
            return redirect()->back()->withInput();
        }
    }

        // File: TransaksiController.php

    // A. Menampilkan Form Peminjaman Buku
    public function pinjam()
    {
        $data['title'] = 'Pinjam Buku Baru';
        
        // Memuat semua data peminjam dan buku untuk dropdown/select
        $peminjamModel = new \App\Models\PeminjamModel();
        $bookModel = new \App\Models\BookModel();

        $data['peminjam'] = $peminjamModel->findAll();
        // Hanya tampilkan buku yang stoknya > 0
        $data['buku'] = $bookModel->where('stok >', 0)->findAll(); 

        echo view('layout/v_head', $data);
        // PASTIKAN NAMA VIEW SUDAH BENAR: v_peminjaman
        echo view('transaksi/v_peminjaman', $data); 
        echo view('layout/v_footer');
    }
    // ... metode savePinjam() dan lainnya tetap sama
}