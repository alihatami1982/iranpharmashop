<?php
namespace App\Controllers\Admin;

use App\Core\Database; // این خط بسیار مهم است
use App\Core\Controller;
use App\Models\Product; // یا مدل مربوطه
use PDO; // این خط را اضافه کنید


class ProductController extends Controller {
    private $model; // ۱. تعریف ویژگی

    public function __construct() {
        // ۲. مقداردهی اولیه (این بخش احتمالاً در کد شما فراموش شده یا غلط است)
        $this->model = new Product(); 
    }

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

    // متد برای نمایش صفحه ویرایش محصول   
    public function edit($id) {
        // ۱. دریافت اطلاعات محصول بر اساس ID
        $product = $this->model->findById($id);
        
        if (!$product) {
            die("محصول مورد نظر یافت نشد!");
        }
    
        // ۲. دریافت لیست دسته‌بندی‌ها برای نمایش در فرم
        $categories = $this->model->getAllCategories();
    
        // ۳. ارسال داده‌ها به ویو و استفاده از همان Layout ادمین
        $data = [
            'title' => 'ویرایش محصول',
            'product' => $product,
            'categories' => $categories
        ];
    
        // فراخوانی متد render با همان Layout که در index استفاده کردی
        $this->render('admin/products/edit', $data, 'admin/layouts/admin');
    }
    

    // متد ذخیره تغییرات
    public function update($id) {
        // ۱. دریافت داده‌ها و اعتبارسنجی (مشابه متد store)
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        // ... سایر فیلدها (قیمت، موجودی و ...)
    
        // ۲. مدیریت تصویر (بسیار مهم)
        $currentImage = $_POST['current_image']; // تصویر فعلی که از فرم (input hidden) می‌آید
        $newImage = $_FILES['image']['name'] ?? '';
    
        if (!empty($newImage)) {
            // اگر کاربر تصویر جدیدی انتخاب کرده:
            // الف) فایل جدید را آپلود کن
            // ب) تصویر قدیمی را از پوشه حذف کن (اختیاری اما برای مدیریت فضا بهتر است)
            $imagePath = $this->uploadImage($_FILES['image']); 
            $imageToSave = $imagePath;
        } else {
            // اگر کاربر چیزی انتخاب نکرد، همان تصویر قبلی بماند
            $imageToSave = $currentImage;
        }
    
        // ۳. آپدیت در دیتابیس با استفاده از PDO
        $success = $this->model->update($id, [
            'name' => $name,
            'category_id' => $categoryId,
            'image' => $imageToSave,
            // ... بقیه فیلدها
        ]);
    
        if ($success) {
            $this->sendJsonResponse(['success' => true, 'message' => 'محصول با موفقیت ویرایش شد']);
        } else {
            $this->sendJsonResponse(['success' => false, 'message' => 'خطا در ویرایش محصول'], 500);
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

