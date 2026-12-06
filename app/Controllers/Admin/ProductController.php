<?php
namespace App\Controllers\Admin;

use App\Core\Database; // این خط بسیار مهم است
use App\Core\Controller;
use App\Models\Product; // یا مدل مربوطه
use PDO; // این خط را اضافه کنید


class ProductController extends Controller {
    private $model; // ۱. تعریف ویژگی

    public function __construct() {
        // ۲. مقداردهی اولیه 
        $this->model = new Product(); 
    }

        /**
     * یک متد کمکی برای ارسال پاسخ‌های JSON (چون از Fetch استفاده می‌کنیم)
     */
    private function sendJsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit; // حتماً باید خروج کنیم تا چیزی بعد از JSON چاپ نشود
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
            $uploadDir = dirname(__DIR__, 3) . '/public/uploads/products/';

            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    $this->sendJsonResponse([
                        'success' => false,
                        'message' => 'امکان ایجاد پوشه تصاویر وجود ندارد.'
                    ], 500);
                    return;
                }
            }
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
    

    // متد ذخیره تغییرات ویرایش شده
    public function update($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        try {

            // دریافت اطلاعات فرم
            $data = $_POST;


            $oldProduct = $this->model->findById($id);

            if (!$oldProduct) {
                throw new \Exception('محصول مورد نظر پیدا نشد.');
            }

            $oldImage = $oldProduct['image'];

            // اگر تصویر جدید انتخاب شده باشد
            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $newImageUploaded = false;
                $imageName = null;

                $file = $_FILES['image'];

                // بررسی خطای آپلود
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    throw new \Exception('خطا در آپلود تصویر.');
                }

                // بررسی نوع واقعی فایل
                $mimeType = mime_content_type($file['tmp_name']);

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowedTypes[$mimeType])) {
                    throw new \Exception('فرمت تصویر باید JPG، PNG یا WEBP باشد.');
                }

                // محدودیت حجم: ۲ مگابایت
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new \Exception('حجم تصویر نباید بیشتر از ۲ مگابایت باشد.');
                }

                // نام تصادفی تصویر
                $extension = $allowedTypes[$mimeType];

                $imageName = bin2hex(random_bytes(16)) . '.' . $extension;

                // مسیر پوشه آپلود
            
                $uploadDir = dirname(__DIR__, 3) . '/public/uploads/products/';
                // ایجاد پوشه در صورت نبودن
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0755, true)) {
                        throw new \Exception('امکان ایجاد پوشه تصاویر وجود ندارد.');
                    }
                }

                // انتقال تصویر
                // مسیر نهایی ذخیره تصویر
                $destination = $uploadDir . $imageName;

                // بررسی وجود پوشه
                if (!is_dir($uploadDir)) {
                    throw new \Exception('پوشه آپلود پیدا نشد: ' . $uploadDir);
                }

                // بررسی مجوز نوشتن
                if (!is_writable($uploadDir)) {
                    throw new \Exception('پوشه آپلود مجوز نوشتن ندارد.');
                }

                // انتقال فایل
                if (!move_uploaded_file($file['tmp_name'], $destination)) {
                    throw new \Exception('انتقال تصویر به پوشه مقصد ناموفق بود.');
                    }


                $newImageUploaded = true;
                // قرار دادن نام تصویر در اطلاعات ارسالی به مدل
                $data['image'] = $imageName;
            }

        // به‌روزرسانی اطلاعات محصول
        // به‌روزرسانی اطلاعات محصول در دیتابیس
        $success = $this->model->update($id, $data);

        if ($success) {

            // حذف تصویر قبلی، فقط در صورت آپلود تصویر جدید
            if ($newImageUploaded && !empty($oldImage)) {

                $uploadDir = dirname(__DIR__, 3) . '/public/uploads/products/';

                $oldImagePath = $uploadDir . basename($oldImage);

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            echo json_encode([
                'success' => true,
                'message' => 'محصول با موفقیت ویرایش شد.'
            ]);

        } else {

            echo json_encode([
                'success' => false,
                'message' => 'تغییری در اطلاعات محصول ایجاد نشد.'
            ]);
        }

        } catch (\Throwable $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;
    }

    // متد برای حذف
    public function delete($id){
        header('Content-Type: application/json; charset=utf-8');

        try {

            // دریافت اطلاعات محصول قبل از حذف
            $product = $this->model->findById($id);

            if (!$product) {
                throw new \Exception('محصول موردنظر پیدا نشد.');
            }

            // نام تصویر محصول
            $imageName = $product['image'];

            // حذف محصول از دیتابیس
            $success = $this->model->delete($id);

            if (!$success) {
                throw new \Exception('حذف محصول از دیتابیس انجام نشد.');
            }

            // حذف تصویر محصول از سرور
            if (!empty($imageName)) {

                $uploadDir = dirname(__DIR__, 3) . '/public/uploads/products/';

                $imagePath = $uploadDir . basename($imageName);

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            echo json_encode([
                'success' => true,
                'message' => 'محصول با موفقیت حذف شد.'
            ]);

        } catch (\Throwable $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;
    }

    // متد غیرفعال‌سازی محصول و فعال‌سازی مجدد.
    public function changeStatus($id)
    {
        header('Content-Type: application/json; charset=utf-8');

        try {

            $status = $_POST['status'] ?? null;

            if (!in_array((string)$status, ['0', '1'], true)) {
                throw new \Exception('وضعیت ارسالی معتبر نیست.');
            }

            $success = $this->model->changeStatus($id, (int)$status);

            if ($success) {

                echo json_encode([
                    'success' => true,
                    'message' => $status == 1
                        ? 'محصول با موفقیت فعال شد.'
                        : 'محصول با موفقیت غیرفعال شد.',
                    'status' => (int)$status
                ]);

            } else {

                throw new \Exception('تغییر وضعیت محصول انجام نشد.');

            }

        } catch (\Throwable $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        exit;
    }
}

