<?php

declare(strict_types=1);

namespace App\Controllers\Frontend;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\CSRF;
use App\Models\Cart;

class CartController extends Controller
{
    /*** نمایش سبد خرید */
    public function index(): void
    {
        Session::start();

        $products = [];
        $total = 0;

        $userId = (int) Session::get('user_id', 0);
        $userRole = Session::get('user_role');

        // سبد خرید مشتری واردشده از دیتابیس
        if ($userId > 0 && $userRole === 'customer') {

            $cartModel = new Cart();
            $rows = $cartModel->getItems($userId);

            foreach ($rows as $product) {
                $qty = (int) $product['quantity'];

                $product['subtotal'] = (float) $product['price'] * $qty;

                $total += $product['subtotal'];

                $products[] = $product;
            }

        } else {

            // سبد خرید مهمان از Session
            $cart = Session::get('cart', []);

            if (!empty($cart)) {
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

                foreach ($rows as $product) {
                    $id = (int) $product['id'];
                    $qty = (int) $cart[$id];

                    $product['quantity'] = $qty;
                    $product['subtotal'] = (float) $product['price'] * $qty;

                    $total += $product['subtotal'];

                    $products[] = $product;
                }
            }
        }

        $data = [
            'title' => 'سبد خرید | فروشگاه ایران',
            'products' => $products,
            'total' => $total,
            'csrfToken' => CSRF::token()
        ];

        $this->render(
            'frontend/cart/index',
            $data,
            'frontend/layouts/main'
        );
    }


    /*** افزودن محصول به سبد خرید*/
    public function add(): void
    {
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('درخواست نامعتبر است. صفحه را تازه‌سازی کنید.');
        }

        $id = (int) ($_POST['product_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        if ($id <= 0) {
            header('Location: ' . BASE_URL . '/products');
            exit;
        }

        $userId = (int) Session::get('user_id', 0);
        $userRole = Session::get('user_role');

        // افزودن به سبد دیتابیسی مشتری
        if ($userId > 0 && $userRole === 'customer') {

            try {
                $cartModel = new Cart();
                $cartModel->addItem($userId, $id, $quantity);
            } catch (\RuntimeException $e) {
                header('Location: ' . BASE_URL . '/products');
                exit;
            }

        } else {

            // افزودن به سبد مهمان
            $db = Database::getInstance()->getConnection();

            $stmt = $db->prepare("
                SELECT id, stock
                FROM products
                WHERE id = :id
                AND is_active = 1
                LIMIT 1
            ");

            $stmt->execute(['id' => $id]);

            $product = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$product || (int) $product['stock'] <= 0) {
                header('Location: ' . BASE_URL . '/products');
                exit;
            }

            $cart = Session::get('cart', []);

            $currentQuantity = (int) ($cart[$id] ?? 0);

            $cart[$id] = min(
                $currentQuantity + $quantity,
                (int) $product['stock'],
                99
            );

            Session::set('cart', $cart);
        }

        header('Location: ' . BASE_URL . '/cart?added=1');
        exit;
    }

    
    /**
     * به‌روزرسانی تعداد محصولات سبد خرید
     */
    public function update(): void
    {
        Session::start();

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('درخواست نامعتبر است. صفحه را تازه‌سازی کنید.');
        }

        $quantities = $_POST['qty'] ?? [];

        if (!is_array($quantities)) {
            header('Location: ' . BASE_URL . '/cart');
            exit;
        }

        $userId = (int) Session::get('user_id', 0);
        $userRole = Session::get('user_role');

        // به‌روزرسانی سبد دیتابیسی مشتری
        if ($userId > 0 && $userRole === 'customer') {

            $cartModel = new Cart();

            foreach ($quantities as $id => $quantity) {
                $id = (int) $id;
                $quantity = (int) $quantity;

                if ($id <= 0) {
                    continue;
                }

                if ($quantity <= 0) {
                    $cartModel->removeItem($userId, $id);
                    continue;
                }

                $cartModel->updateItem($userId, $id, $quantity);
            }

        } else {

            // به‌روزرسانی سبد مهمان
            $cart = Session::get('cart', []);
            $db = Database::getInstance()->getConnection();

            foreach ($quantities as $id => $quantity) {

                $id = (int) $id;

                if (!isset($cart[$id])) {
                    continue;
                }

                $stmt = $db->prepare("
                    SELECT stock
                    FROM products
                    WHERE id = :id
                    AND is_active = 1
                    LIMIT 1
                ");

                $stmt->execute(['id' => $id]);

                $product = $stmt->fetch(\PDO::FETCH_ASSOC);

                if (!$product || (int) $product['stock'] <= 0) {
                    unset($cart[$id]);
                    continue;
                }

                $quantity = max(1, (int) $quantity);

                $cart[$id] = min(
                    $quantity,
                    (int) $product['stock'],
                    99
                );
            }

            Session::set('cart', $cart);
        }

        header('Location: ' . BASE_URL . '/cart?updated=1');
        exit;
    }


    
    /**
     * حذف محصول از سبد خرید
     */
    public function remove(): void
    {
        Session::start();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (!CSRF::validate($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('درخواست نامعتبر است. صفحه را تازه‌سازی کنید.');
        }

        $id = (int) ($_POST['product_id'] ?? 0);

        if ($id > 0) {
            $userId = (int) Session::get('user_id', 0);
            $userRole = Session::get('user_role');

            // حذف از سبد دیتابیسی مشتری
            if ($userId > 0 && $userRole === 'customer') {

                $cartModel = new Cart();
                $cartModel->removeItem($userId, $id);

            } else {

                // حذف از سبد مهمان
                $cart = Session::get('cart', []);

                if (isset($cart[$id])) {
                    unset($cart[$id]);
                }

                Session::set('cart', $cart);
            }
        }

        header('Location: ' . BASE_URL . '/cart?removed=1');
        exit;
    }


}
