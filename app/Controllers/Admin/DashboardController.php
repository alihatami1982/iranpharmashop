<?php

namespace App\Controllers\Admin;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'داشبورد مدیریت'
        ];

        $this->render(
            'admin/dashboard/index',
            $data,
            'admin/layouts/admin'
        );
    }
}