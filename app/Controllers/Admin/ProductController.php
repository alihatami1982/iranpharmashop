<?php
namespace App\Controllers\Admin;

use App\Core\Database; // این خط بسیار مهم است
use App\Core\Controller;
use App\Models\Product; // یا مدل مربوطه
use PDO; // این خط را اضافه کنید


class ProductController extends Controller {

    // لیست محصولات
    // public function index() {
    //     $db = Database::getInstance()->getConnection();
    //     $stmt = $db->prepare("SELECT * FROM products ORDER BY id DESC");
    //     $stmt->execute();
    //     $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //     $data = [
    //         'title' => 'لیست محصولات',
    //         'products' => $products
    //     ];

    //     $this->render('admin/products/index', $data, 'admin/layouts/admin');
    // }

    // --- متد جدید برای نمایش فرم ساخت محصول ---
    // public function create() {
    //     $db = Database::getInstance()->getConnection();
    //     $stmt = $db->prepare("SELECT * FROM products ORDER BY id DESC");
    //     $stmt->execute();
    //     $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //     $stmt = $db->query("SELECT id, name FROM categories");
    //     $categories = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    //     $data = [
    //         'title' => 'لیست محصولات',
    //         'products' => $products,
    //         'categories' => $categories
    //     ];
    //     // نمایش ویوی فرم (مسیر فایل ویو را چک کنید که درست باشد)
    //     // فرض بر این است که فایل ویو شما در admin/products/create.php قرار دارد
    //     $this->render('admin/products/create', $data, 'admin/layouts/admin');
    // }

    // لیست محصولات
public function index() {
    $db = Database::getInstance()->getConnection();

    // استفاده از LEFT JOIN برای اینکه اگر محصولی دسته بندی نداشت، باز هم در لیست نمایش داده شود
    // و استفاده از AS برای نام مستعار دسته بندی
    $sql = "SELECT 
                products.*, 
                categories.name AS category_name 
            FROM 
                products 
            LEFT JOIN 
                categories ON products.category_id = categories.id 
            ORDER BY 
                products.id DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM categories ORDER BY id DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = [
        'title' => 'لیست محصولات',
        'products' => $products,
        'categories'=> $categories
    ];

    // echo "<pre>"; print_r($data); echo "</pre>"; 
    //  die(); 

    $this->render('admin/products/index', $data, 'admin/layouts/admin');
}

// public function index() {
//     $db = Database::getInstance()->getConnection();

//     // این کوئری را برای تست استفاده کنید
//     $sql = "SELECT products.name, categories.name as cat_name 
//             FROM products 
//             LEFT JOIN categories ON products.category_id = categories.id";

//     $stmt = $db->prepare($sql);
//     $stmt->execute();
//     $test_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

//     // این خط را برای تست اضافه کنید تا در صفحه سایت ببینید آیا دیتایی می‌آید یا نه
//     echo "<pre>"; print_r($test_data); echo "</pre>"; 
//     die(); 
// }


    // متد برای ذخیره سازی 
    public function store() {
        // ۱. بررسی اینکه درخواست حتما POST باشد
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJsonResponse(['success' => false, 'message' => 'روش ارسال نامعتبر است.'], 405);
            return;
        }
    
        // ۲. دریافت داده‌ها و پاکسازی (Sanitization)
        $name        = strip_tags(trim($_POST['name'] ?? ''));
        $category_id = filter_var($_POST['category_id'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $old_price   = filter_var($_POST['old_price'] ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $price       = filter_var($_POST['price'] ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $stock       = filter_var($_POST['stock'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
        $sku         = strip_tags(trim($_POST['sku'] ?? ''));
        $description = strip_tags(trim($_POST['description'] ?? ''));
    
        // ۳. اعتبارسنجی ساده (Validation)
        if (empty($name) || empty($price)) {
            $this->sendJsonResponse(['success' => false, 'message' => 'نام و قیمت محصول الزامی هستند.'], 400);
            return;
        }
    
        // ۴. مدیریت آپلود عکس اصلی (قبل از ورود به try)
        $mainImageName = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../../public/uploads/products/'; 
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $mainImageName = uniqid('prod_') . '.' . $fileExtension;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $mainImageName);
        }
    
        try {
            // ۵. اتصال به دیتابیس
            $db = Database::getInstance()->getConnection();
    
            // ۶. آماده‌سازی و اجرای کوئری (همه مقادیر در یک مرحله ذخیره می‌شوند)
            $sql = "INSERT INTO products (name, category_id, old_price, price, stock, sku, description, image) 
                    VALUES (:name, :category_id, :old_price, :price, :stock, :sku, :description, :image)";
            
            $stmt = $db->prepare($sql);
            
            $stmt->execute([
                ':name'        => $name,
                ':category_id'    => $category_id,
                ':old_price'   => $old_price,
                ':price'       => $price,
                ':stock'       => $stock,
                ':sku'         => $sku,
                ':description' => $description,
                ':image'       => $mainImageName // اضافه کردن عکس به کوئری اصلی
            ]);
    
            // ۷. ارسال پاسخ موفقیت‌آمیز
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

