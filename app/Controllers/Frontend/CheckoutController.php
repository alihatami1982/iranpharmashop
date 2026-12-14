<?php

declare(strict_types=1);

namespace App\Controllers\Frontend;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\Cart;
use App\Core\CSRF;

class CheckoutController extends Controller
{
        
    /*** نمایش صفحه تسویه حساب */
    public function index(): void
    {
        Session::start();

        $userId = (int) Session::get('user_id', 0);
        $userRole = Session::get('user_role');

        $isCustomer = $userId > 0 && $userRole === 'customer';

        $cartModel = null;

        // دریافت سبد از دیتابیس برای مشتری
        if ($isCustomer) {
            $cartModel = new Cart();
            $cart = $cartModel->getQuantities($userId);
        } else {
            // دریافت سبد از Session برای مهمان
            $cart = Session::get('cart', []);
        }

        if (empty($cart)) {
            header('Location: ' . BASE_URL . '/cart');
            exit;
        }

        $db = Database::getInstance()->getConnection();

        $ids = array_map('intval', array_keys($cart));
        $ids = array_values(array_filter($ids, fn($id) => $id > 0));

        if (empty($ids)) {
            header('Location: ' . BASE_URL . '/cart');
            exit;
        }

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

                if ($isCustomer) {
                    if ($quantity > 0) {
                        $cartModel->updateItem($userId, $id, $quantity);
                    } else {
                        $cartModel->removeItem($userId, $id);
                    }
                } else {
                    $cart[$id] = $quantity;
                }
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

        // ذخیره تغییرات فقط برای سبد مهمان
        if (!$isCustomer) {
            Session::set('cart', $cart);
        }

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



    
    /*** پردازش و ثبت نهایی سفارش */
    public function process(): void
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

        $userId = (int) Session::get('user_id', 0);
        $userRole = Session::get('user_role');

        $isCustomer = $userId > 0 && $userRole === 'customer';

        // دریافت سبد از منبع صحیح
        if ($isCustomer) {
            $cartModel = new Cart();
            $cart = $cartModel->getQuantities($userId);
        } else {
            $cartModel = null;
            $cart = Session::get('cart', []);
        }

        if (empty($cart)) {
            header('Location: ' . BASE_URL . '/cart');
            exit;
        }

        // دریافت و اعتبارسنجی اطلاعات گیرنده
        $recipientName = trim($_POST['recipient_name'] ?? '');
        $recipientMobile = trim($_POST['recipient_mobile'] ?? '');
        $province = trim($_POST['province'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $deliveryMethod = $_POST['delivery_method'] ?? '';
        $deliveryNotes = trim($_POST['delivery_notes'] ?? '');

        if (
            $recipientName === '' ||
            $recipientMobile === '' ||
            $province === '' ||
            $city === '' ||
            $postalCode === '' ||
            $address === ''
        ) {
            http_response_code(422);
            exit('لطفاً تمام اطلاعات ضروری را وارد کنید.');
        }

        if (!preg_match('/^09\d{9}$/', $recipientMobile)) {
            http_response_code(422);
            exit('شماره موبایل معتبر نیست.');
        }

        if (!preg_match('/^\d{10}$/', $postalCode)) {
            http_response_code(422);
            exit('کد پستی باید ۱۰ رقم باشد.');
        }

        if (!in_array($deliveryMethod, ['courier', 'post'], true)) {
            http_response_code(422);
            exit('روش ارسال معتبر نیست.');
        }

        // کنترل تطابق شهر قم با روش ارسال
        if (
            ($city === 'قم' && $deliveryMethod !== 'courier') ||
            ($city !== 'قم' && $deliveryMethod !== 'post')
        ) {
            http_response_code(422);
            exit('روش ارسال با شهر انتخاب‌شده مطابقت ندارد.');
        }

        $db = Database::getInstance()->getConnection();

        try {
            $db->beginTransaction();

            // اعتبارسنجی شناسه محصولات
            $ids = array_map('intval', array_keys($cart));
            $ids = array_values(array_filter($ids, fn($id) => $id > 0));

            if (empty($ids)) {
                throw new \RuntimeException('سبد خرید معتبر نیست.');
            }

            sort($ids);

            $placeholders = implode(',', array_fill(0, count($ids), '?'));

            // قفل محصولات برای جلوگیری از فروش بیش از موجودی
            $stmt = $db->prepare("
                SELECT id, name, sku, price, stock
                FROM products
                WHERE id IN ($placeholders)
                AND is_active = 1
                ORDER BY id
                FOR UPDATE
            ");

            $stmt->execute($ids);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            if (count($rows) !== count($ids)) {
                throw new \RuntimeException(
                    'یکی از محصولات سبد خرید دیگر در دسترس نیست.'
                );
            }

            $orderItems = [];
            $total = 0;

            foreach ($rows as $product) {
                $id = (int) $product['id'];
                $quantity = (int) ($cart[$id] ?? 0);
                $stock = (int) $product['stock'];

                if ($quantity <= 0 || $quantity > 99 || $quantity > $stock) {
                    throw new \RuntimeException(
                        'موجودی محصول «' . $product['name'] . '» کافی نیست.'
                    );
                }

                $unitPrice = (string) $product['price'];
                $subtotal = (float) $unitPrice * $quantity;

                $total += $subtotal;

                $orderItems[] = [
                    'product_id' => $id,
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => number_format($subtotal, 2, '.', '')
                ];
            }

            // هزینه ارسال فعلاً رایگان است
            $shippingCost = 0;
            $payableAmount = $total;

            // تولید شماره سفارش
            $orderNumber = 'IR-' . date('YmdHis') . random_int(100, 999);

            // فقط مشتری واردشده به سفارش متصل می‌شود
            $orderUserId = $isCustomer ? $userId : null;

            // ثبت سفارش اصلی
            $stmt = $db->prepare("
                INSERT INTO orders (
                    user_id,
                    order_number,
                    customer_name,
                    customer_mobile,
                    total_amount,
                    shipping_cost,
                    payable_amount,
                    status,
                    payment_status
                ) VALUES (
                    :user_id,
                    :order_number,
                    :customer_name,
                    :customer_mobile,
                    :total_amount,
                    :shipping_cost,
                    :payable_amount,
                    'pending',
                    'unpaid'
                )
            ");

            $stmt->execute([
                'user_id' => $orderUserId,
                'order_number' => $orderNumber,
                'customer_name' => $recipientName,
                'customer_mobile' => $recipientMobile,
                'total_amount' => number_format($total, 2, '.', ''),
                'shipping_cost' => $shippingCost,
                'payable_amount' => number_format($payableAmount, 2, '.', '')
            ]);

            $orderId = (int) $db->lastInsertId();

            // ثبت اقلام سفارش و کاهش موجودی
            $itemStmt = $db->prepare("
                INSERT INTO order_items (
                    order_id,
                    product_id,
                    product_name,
                    product_sku,
                    unit_price,
                    quantity,
                    subtotal
                ) VALUES (
                    :order_id,
                    :product_id,
                    :product_name,
                    :product_sku,
                    :unit_price,
                    :quantity,
                    :subtotal
                )
            ");

            $stockStmt = $db->prepare("
                UPDATE products
                SET stock = stock - :quantity
                WHERE id = :id
                AND stock >= :check_quantity
            ");

            foreach ($orderItems as $item) {
                $itemStmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_sku' => $item['product_sku'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal']
                ]);

                $stockStmt->execute([
                    'quantity' => $item['quantity'],
                    'id' => $item['product_id'],
                    'check_quantity' => $item['quantity']
                ]);

                if ($stockStmt->rowCount() !== 1) {
                    throw new \RuntimeException(
                        'خطا در به‌روزرسانی موجودی محصول.'
                    );
                }
            }

            // ثبت نشانی گیرنده
            $addressStmt = $db->prepare("
                INSERT INTO order_addresses (
                    order_id,
                    recipient_name,
                    recipient_mobile,
                    province,
                    city,
                    postal_code,
                    address,
                    delivery_method,
                    delivery_notes
                ) VALUES (
                    :order_id,
                    :recipient_name,
                    :recipient_mobile,
                    :province,
                    :city,
                    :postal_code,
                    :address,
                    :delivery_method,
                    :delivery_notes
                )
            ");

            $addressStmt->execute([
                'order_id' => $orderId,
                'recipient_name' => $recipientName,
                'recipient_mobile' => $recipientMobile,
                'province' => $province,
                'city' => $city,
                'postal_code' => $postalCode,
                'address' => $address,
                'delivery_method' => $deliveryMethod,
                'delivery_notes' => $deliveryNotes !== '' ? $deliveryNotes : null
            ]);

            // پاک کردن سبد مشتری داخل تراکنش
            if ($isCustomer) {
                $cartModel->clearCart($userId);
            }

            // ثبت نهایی تمام عملیات
            $db->commit();

            // پاک کردن سبد مهمان فقط پس از ثبت موفق سفارش
            if (!$isCustomer) {
                Session::remove('cart');
            }

            header(
                'Location: ' . BASE_URL .
                '/checkout/success?order=' . urlencode($orderNumber)
            );
            exit;

        } catch (\Throwable $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Checkout Error: ' . $e->getMessage());

            http_response_code(500);
            exit('ثبت سفارش با خطا مواجه شد. لطفاً دوباره تلاش کنید.');
        }
    }



    
    /*** نمایش نتیجه موفق ثبت سفارش */
    public function success(): void
    {
        Session::start();

        $orderNumber = trim($_GET['order'] ?? '');

        if ($orderNumber === '') {
            header('Location: ' . BASE_URL . '/');
            exit;
        }

        $userId = (int) Session::get('user_id', 0);
        $userRole = Session::get('user_role');

        $db = Database::getInstance()->getConnection();

        $sql = "
            SELECT
                id,
                order_number,
                customer_name,
                total_amount,
                shipping_cost,
                payable_amount,
                status,
                created_at
            FROM orders
            WHERE order_number = :order_number
        ";

        if ($userRole === 'customer' && $userId > 0) {
            $sql .= " AND user_id = :user_id";
        } else {
            $sql .= " AND user_id IS NULL";
        }

        $sql .= " LIMIT 1";

        $stmt = $db->prepare($sql);

        $params = [
            'order_number' => $orderNumber
        ];

        if ($userRole === 'customer' && $userId > 0) {
            $params['user_id'] = $userId;
        }

        $stmt->execute($params);

        $order = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$order) {
            header('Location: ' . BASE_URL . '/');
            exit;
        }

        $data = [
            'title' => 'ثبت موفق سفارش',
            'order' => $order
        ];

        $this->render(
            'frontend/checkout/success',
            $data,
            'frontend/layouts/main'
        );
    }


}
