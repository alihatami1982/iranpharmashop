<?php
namespace App\Controllers\Admin;

use App\Core\Database; // این خط بسیار مهم است
use App\Core\Controller;
use App\Models\Product; // یا مدل مربوطه
use PDO; // این خط را اضافه کنید


class ProductController extends Controller {

    // لیست محصولات
    public function index() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM products ORDER BY id DESC");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $data = [
            'title' => 'لیست محصولات',
            'products' => $products
        ];

        $this->render('admin/products/index', $data, 'admin/layouts/admin');
    }

    // --- متد جدید برای نمایش فرم ساخت محصول ---
    public function create() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM products ORDER BY id DESC");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $data = [
            'title' => 'لیست محصولات',
            'products' => $products
        ];
        // نمایش ویوی فرم (مسیر فایل ویو را چک کنید که درست باشد)
        // فرض بر این است که فایل ویو شما در admin/products/create.php قرار دارد
        $this->render('admin/products/create', $data, 'admin/layouts/admin');
    }

    // متد برای ذخیره سازی (که در روت‌ها تعریف کردیم)
    // public function store() {
        // بعداً اینجا کد ذخیره در دیتابیس را می‌نویسیم
    // }


    public function store() {
        // ۱. بررسی اینکه درخواست حتما POST باشد
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJsonResponse(['success' => false, 'message' => 'روش ارسال نامعتبر است.'], 405);
            return;
        }

        // ۲. دریافت داده‌ها و پاکسازی (Sanitization)
        $name        = strip_tags(trim($_POST['name'] ?? ''));
        $category    = strip_tags(trim($_POST['category'] ?? ''));
        $old_price   = filter_var($_POST['old_price'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $price       = filter_var($_POST['price'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $stock       = filter_var($_POST['stock'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $sku         = strip_tags(trim($_POST['sku'] ?? ''));
        $description = strip_tags(trim($_POST['description'] ?? ''));

        // ۳. اعتبارسنجی ساده (Validation)
        if (empty($name) || empty($price)) {
            $this->sendJsonResponse(['success' => false, 'message' => 'نام و قیمت محصول الزامی هستند.'], 400);
            return;
        }

        try {
            // ۴. اتصال به دیتابیس
            $db = Database::getInstance()->getConnection();

            // ۵. آماده‌سازی کوئری (استفاده از Prepared Statements برای امنیت در برابر SQL Injection)
            $sql = "INSERT INTO products (name, category, old_price, price, stock, sku, description) 
                    VALUES (:name, :category, :old_price, :price, :stock, :sku, :description)";
            
            $stmt = $db->prepare($sql);
            
            $stmt->execute([
                ':name'        => $name,
                ':category'    => $category,
                ':old_price'   => $old_price,
                ':price'       => $price,
                ':stock'       => $stock,
                ':sku'         => $sku,
                ':description' => $description
            ]);

            // ۶. ارسال پاسخ موفقیت‌آمیز به جاوااسکریپت
            $this->sendJsonResponse(['success' => true, 'message' => 'محصول با موفقیت ثبت شد.']);

        } catch (\PDOException $e) {
            // مدیریت خطاهای دیتابیس (مثلاً اگر SKU تکراری باشد)
            $this->sendJsonResponse(['success' => false, 'message' => 'خطای دیتابیس: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['success' => false, 'message' => 'خطای غیرمنتظره: ' . $e->getMessage()], 500);
        }
    }

    /**
     * یک متد کمکی برای ارسال پاسخ‌های JSON (چون از Fetch استفاده می‌کنیم)
     */
    private function sendJsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit; // حتماً باید خروج کنیم تا چیزی بعد از JSON چاپ نشود
    }



    // متد برای حذف
    public function delete($id) {
        // بعداً اینجا کد حذف را می‌نویسیم
    }
}

