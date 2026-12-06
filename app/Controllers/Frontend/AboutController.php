<?php

namespace App\Controllers\Frontend;

use App\Core\Controller;

class AboutController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'درباره ما | فروشگاه ایران'
        ];

        $this->render(
            'frontend/about/index',
            $data,
            'frontend/layouts/main'
        );
    }
}