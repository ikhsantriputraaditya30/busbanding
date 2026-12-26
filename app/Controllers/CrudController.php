<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use Config\Database;

// Alur tambah/ubah/hapus yang dipakai bersama oleh data master
abstract class CrudController extends BaseController
{
    protected string $path;   // contoh: admin/cities
    protected string $label;  // contoh: Kota

    abstract protected function model(): Model;

    /** [kolom => ['label', 'type', 'rules', 'options' => [nilai => teks]]] */
    abstract protected function fields(): array;

    /** [judul kolom tabel => [baris...]] */
    abstract protected function table(): array;

    /** Validasi lintas kolom; kembalikan daftar pesan kesalahan. */
    protected function extraErrors(array $data, ?int $id): array
    {
        return [];
    }

    /** [tabel => [kolom]] yang merujuk ke data ini */
    protected function usedBy(): array
    {
        return [];
    }

    public function index()
    {
        [$headers, $rows] = $this->table();

        return view('admin/crud/index', [
            'title'   => 'Manajemen ' . $this->label,
            'label'   => $this->label,
            'path'    => $this->path,
            'headers' => $headers,
            'rows'    => $rows,
        ]);
    }

    public function create()
    {
        return $this->form();
    }

    public function edit(int $id)
    {
        $row = $this->model()->find($id);

        return $row ? $this->form($row) : $this->back('error', 'Data tidak ditemukan.');
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        return $this->model()->find($id) ? $this->save($id) : $this->back('error', 'Data tidak ditemukan.');
    }

    public function delete(int $id)
    {
        if (!$this->model()->find($id)) {
            return $this->back('error', 'Data tidak ditemukan.');
        }

        $db = Database::connect();

        foreach ($this->usedBy() as $table => $columns) {
            foreach ($columns as $column) {
                if ($db->table($table)->where($column, $id)->countAllResults() > 0) {
                    return $this->back('error', $this->label . ' tidak dapat dihapus karena masih digunakan.');
                }
            }
        }

        try {
            $this->model()->delete($id);
        } catch (DatabaseException $e) {
            return $this->back('error', $this->label . ' tidak dapat dihapus karena masih digunakan.');
        }

        return $this->back('success', $this->label . ' berhasil dihapus.');
    }

    private function form(?array $row = null)
    {
        return view('admin/crud/form', [
            'title'  => ($row ? 'Ubah ' : 'Tambah ') . $this->label,
            'path'   => $this->path,
            'action' => $row ? $this->path . '/update/' . $row['id'] : $this->path . '/store',
            'fields' => $this->fields(),
            'row'    => $row ?? [],
        ]);
    }

    private function save(?int $id)
    {
        $fields = $this->fields();
        $rules  = [];
        $data   = [];

        foreach ($fields as $name => $field) {
            $rules[$name] = ['label' => $field['label'], 'rules' => $field['rules']];
            $data[$name]  = trim((string) $this->request->getPost($name));
        }

        $errors = $this->validateData($data, $rules)
            ? $this->extraErrors($data, $id)
            : $this->validator->getErrors();

        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        foreach ($fields as $name => $field) {
            // Kolom opsional yang kosong disimpan sebagai NULL
            if ($data[$name] === '' && str_contains($field['rules'], 'permit_empty')) {
                $data[$name] = null;
                continue;
            }

            if ($field['type'] === 'datetime-local') {
                $data[$name] = date('Y-m-d H:i:s', strtotime($data[$name]));
            }
        }

        $id === null ? $this->model()->insert($data) : $this->model()->update($id, $data);

        return $this->back('success', $this->label . ' berhasil disimpan.');
    }

    private function back(string $type, string $message)
    {
        return redirect()->to(site_url($this->path))->with($type, $message);
    }
}
