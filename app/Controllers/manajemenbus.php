<?php

namespace App\Controllers;

use App\Models\BusModel;
use Config\Database;

class ManajemenBus extends BaseController
{
    protected $busModel;

    public function __construct()
    {
        $this->busModel = new BusModel();
    }

    // Menampilkan daftar bus
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')
                ->with('error', 'Akses ditolak.');
        }

        $db = Database::connect();

        $buses = $db->table('buses b')
            ->select('b.*, o.operator_name')
            ->join('bus_operators o', 'o.id = b.operator_id')
            ->orderBy('b.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/bus/index', [
            'title' => 'Manajemen Bus',
            'buses' => $buses
        ]);
    }

    // Menampilkan form tambah bus
    public function create()
    {
        if (!session()->get('logged_in') ||
            session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $operators = Database::connect()
            ->table('bus_operators')
            ->where('status', 'aktif')
            ->get()
            ->getResultArray();

        return view('admin/bus/create', [
            'title' => 'Tambah Bus',
            'operators' => $operators
        ]);
    }

    // Menyimpan bus baru
    public function store()
    {
        if (!session()->get('logged_in') ||
            session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $rules = [
            'operator_id' => 'required|is_natural_no_zero|is_not_unique[bus_operators.id]',
            'bus_name' => 'required|max_length[100]',
            'bus_type' => 'required|max_length[100]',
            'plate_number' => 'permit_empty|max_length[20]',
            'total_seats' => 'required|is_natural_no_zero',
            'facilities' => 'permit_empty',
            'image' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[aktif,nonaktif]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->busModel->insert([
            'operator_id' => $this->request->getPost('operator_id'),
            'bus_name' => $this->request->getPost('bus_name'),
            'bus_type' => $this->request->getPost('bus_type'),
            'plate_number' => $this->request->getPost('plate_number'),
            'total_seats' => $this->request->getPost('total_seats'),
            'facilities' => $this->request->getPost('facilities'),
            'image' => $this->request->getPost('image'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/bus')
            ->with('success', 'Data bus berhasil ditambahkan.');
    }

    // Menampilkan form edit bus
    public function edit($id)
    {
        if (!session()->get('logged_in') ||
            session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $bus = $this->busModel->find($id);

        if (!$bus) {
            return redirect()->to('/admin/bus')
                ->with('error', 'Data bus tidak ditemukan.');
        }

        // Sertakan operator milik bus ini walaupun sudah nonaktif
        $operators = Database::connect()
            ->table('bus_operators')
            ->where('status', 'aktif')
            ->orWhere('id', $bus['operator_id'])
            ->get()
            ->getResultArray();

        return view('admin/bus/edit', [
            'title' => 'Edit Bus',
            'bus' => $bus,
            'operators' => $operators
        ]);
    }

    // Memperbarui data bus
    public function update($id)
    {
        if (!session()->get('logged_in') ||
            session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        if (!$this->busModel->find($id)) {
            return redirect()->to('/admin/bus')
                ->with('error', 'Data bus tidak ditemukan.');
        }

        $rules = [
            'operator_id' => 'required|is_natural_no_zero|is_not_unique[bus_operators.id]',
            'bus_name' => 'required|max_length[100]',
            'bus_type' => 'required|max_length[100]',
            'plate_number' => 'permit_empty|max_length[20]',
            'total_seats' => 'required|is_natural_no_zero',
            'facilities' => 'permit_empty',
            'image' => 'permit_empty|max_length[255]',
            'status' => 'required|in_list[aktif,nonaktif]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->busModel->update($id, [
            'operator_id' => $this->request->getPost('operator_id'),
            'bus_name' => $this->request->getPost('bus_name'),
            'bus_type' => $this->request->getPost('bus_type'),
            'plate_number' => $this->request->getPost('plate_number'),
            'total_seats' => $this->request->getPost('total_seats'),
            'facilities' => $this->request->getPost('facilities'),
            'image' => $this->request->getPost('image'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/bus')
            ->with('success', 'Data bus berhasil diperbarui.');
    }

    // Menghapus data bus
    public function delete($id)
    {
        if (!session()->get('logged_in') ||
            session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        if (!$this->busModel->find($id)) {
            return redirect()->to('/admin/bus')
                ->with('error', 'Data bus tidak ditemukan.');
        }

        if (Database::connect()->table('schedules')->where('bus_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/bus')
                ->with('error', 'Bus tidak dapat dihapus karena masih memiliki jadwal.');
        }

        try {
            $this->busModel->delete($id);

            return redirect()->to('/admin/bus')
                ->with('success', 'Data bus berhasil dihapus.');

        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to('/admin/bus')
                ->with('error', 'Bus tidak dapat dihapus karena masih digunakan oleh data lain.');
        }
    }
}
