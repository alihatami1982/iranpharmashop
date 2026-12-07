<?php

namespace App\Controllers\Frontend;

use App\Core\Controller;

class ShippingController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'رویه ارسال سفارش | فروشگاه ایران'
        ];

        $this->render(
            'frontend/shipping/index',
            $data,
            'frontend/layouts/main'
        );
    }
}