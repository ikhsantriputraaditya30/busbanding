<?php

namespace App\Controllers;

class AkunInfo extends BaseController
{
    public function index()
    {
        $sejak = null;
        if (session()->get('logged_in')) {
            $user = (new \App\Models\UserModel())->find((int) session()->get('user_id'));
            $sejak = $user['created_at'] ?? null;
        }
        return $this->response->setJSON(['sejak' => $sejak]);
    }
}