<?php

namespace App\Controllers;

use Config\Database;

class Admin extends BaseController
{
    public function index()
    {
        // Proteksi login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Proteksi khusus admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')
                ->with('error', 'Anda tidak memiliki akses.');
        }

        // Koneksi database
        $db = Database::connect();

        // Mengambil statistik database
        $data = [
            'title' => 'Dashboard Admin BandingBus',

            'total_users' => $db->table('users')
                ->countAllResults(),

            'total_buses' => $db->table('buses')
                ->countAllResults(),

            'total_operators' => $db->table('bus_operators')
                ->countAllResults(),

            'total_schedules' => $db->table('schedules')
                ->countAllResults()
        ];

        return view('admin/dashboard', $data);
    }
}
