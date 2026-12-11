<?php

declare(strict_types=1);

namespace App\Controllers\Frontend;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\CSRF;

class CheckoutController extends Controller
{
    /**
     * نمایش صفحه تسویه حساب
     */
    public function index(): void
    {
        Session::start();

        $cart = Session::get('cart', []);

        // اگر سبد خرید خالی باشد، بازگشت به سبد خرید
        if (empty($cart)) {
            header('Location: ' . BASE_URL . '/cart');
            exit;
        }

        $db = Database::getInstance()->getConnection();

        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $db->prepare("
            SELECT id, name, price, stock, image
            FROM products
            WHERE id IN ($placeholders)
            AND is_active = 1
        ");

        $stmt->execute($ids);

        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $products = [];
        $total = 0;

        foreach ($rows as $product) {
            $id = (int) $product['id'];
            $quantity = (int) ($cart[$id] ?? 0);

            if ($quantity <= 0) {
                continue;
            }

            // کنترل موجودی
            if ($quantity > (int) $product['stock']) {
                $quantity = (int) $product['stock'];
                $cart[$id] = $quantity;
            }

            if ($quantity <= 0) {
                unset($cart[$id]);
                continue;
            }

            $product['quantity'] = $quantity;
            $product['subtotal'] = (float) $product['price'] * $quantity;

            $total += $product['subtotal'];

            $products[] = $product;
        }

        Session::set('cart', $cart);

        if (empty($products)) {
            header('Location: ' . BASE_URL . '/cart');
            exit;
        }

        $data = [
            'title' => 'تسویه حساب | فروشگاه ایران',
            'products' => $products,
            'total' => $total,
            'csrfToken' => CSRF::token()
        ];

        $this->render(
            'frontend/checkout/index',
            $data,
            'frontend/layouts/main'
        );
    }
}
