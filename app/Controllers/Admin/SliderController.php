<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Slider;

class SliderController extends Controller
{
    private Slider $sliderModel;

    private string $uploadDir;

    public function __construct()
    {
        $this->sliderModel = new Slider();

        $projectRoot = dirname(__DIR__, 3);
        $localPublicPath = $projectRoot . '/public';

        if (is_dir($localPublicPath)) {
            $this->uploadDir = $localPublicPath . '/uploads/sliders/';
        } else {
            $this->uploadDir = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')
                . '/uploads/sliders/';
        }
    }

    /**
     * نمایش فهرست اسلایدها
     */
    public function index()
    {
        $data = [
            'title' => 'مدیریت اسلایدر صفحه اصلی',
            'slides' => $this->sliderModel->getAll()
        ];

        $this->render(
            'admin/sliders/index',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * نمایش فرم افزودن اسلاید
     */
    public function create()
    {
        $data = [
            'title' => 'افزودن اسلاید جدید'
        ];

        $this->render(
            'admin/sliders/create',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * ثبت اسلاید جدید
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $title = trim($_POST['title'] ?? '');

        if ($title === '') {
            die('عنوان اسلاید الزامی است.');
        }

        $uploadedFiles = [];

        try {
            $image = $this->uploadImage('image', true);

            $uploadedFiles[] = $image;

            $imageMobile = $this->uploadImage('image_mobile');

            if ($imageMobile !== null) {
                $uploadedFiles[] = $imageMobile;
            }

            $data = [
                'eyebrow' => trim($_POST['eyebrow'] ?? ''),
                'title' => $title,
                'description' => trim($_POST['description'] ?? ''),
                'image' => $image,
                'image_mobile' => $imageMobile,
                'button_text' => trim($_POST['button_text'] ?? ''),
                'button_link' => trim($_POST['button_link'] ?? ''),
                'sort_order' => max(0, (int) ($_POST['sort_order'] ?? 0)),
                'is_active' => (int) ($_POST['is_active'] ?? 0)
            ];

            $this->sliderModel->create($data);

            header('Location: ' . BASE_URL . '/admin/sliders');
            exit;

        } catch (\Throwable $e) {

            foreach ($uploadedFiles as $file) {
                $this->deleteImage($file);
            }

            die('ثبت اسلاید انجام نشد: ' . htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            ));
        }
    }

    /**
     * نمایش فرم ویرایش اسلاید
     */
    public function edit($id)
    {
        $slide = $this->sliderModel->find((int) $id);

        if (!$slide) {
            die('اسلاید موردنظر پیدا نشد.');
        }

        $data = [
            'title' => 'ویرایش اسلاید',
            'slide' => $slide
        ];

        $this->render(
            'admin/sliders/edit',
            $data,
            'admin/layouts/admin'
        );
    }

    /**
     * ذخیره تغییرات اسلاید
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $id = (int) $id;

        $slide = $this->sliderModel->find($id);

        if (!$slide) {
            die('اسلاید موردنظر پیدا نشد.');
        }

        $title = trim($_POST['title'] ?? '');

        if ($title === '') {
            die('عنوان اسلاید الزامی است.');
        }

        $uploadedFiles = [];

        try {
            $newImage = $this->uploadImage('image');

            if ($newImage !== null) {
                $uploadedFiles[] = $newImage;
            }

            $newMobileImage = $this->uploadImage('image_mobile');

            if ($newMobileImage !== null) {
                $uploadedFiles[] = $newMobileImage;
            }

            $data = [
                'eyebrow' => trim($_POST['eyebrow'] ?? ''),
                'title' => $title,
                'description' => trim($_POST['description'] ?? ''),
                'image' => $newImage ?? $slide['image'],
                'image_mobile' => $newMobileImage ?? $slide['image_mobile'],
                'button_text' => trim($_POST['button_text'] ?? ''),
                'button_link' => trim($_POST['button_link'] ?? ''),
                'sort_order' => max(0, (int) ($_POST['sort_order'] ?? 0)),
                'is_active' => (int) ($_POST['is_active'] ?? 0)
            ];

            $success = $this->sliderModel->update($id, $data);

            if (!$success) {
                throw new \Exception('ذخیره تغییرات انجام نشد.');
            }

            // حذف تصاویر قبلی پس از ذخیره موفق
            if ($newImage !== null) {
                $this->deleteImage($slide['image']);
            }

            if ($newMobileImage !== null) {
                $this->deleteImage($slide['image_mobile']);
            }

            header('Location: ' . BASE_URL . '/admin/sliders');
            exit;

        } catch (\Throwable $e) {

            foreach ($uploadedFiles as $file) {
                $this->deleteImage($file);
            }

            die('ویرایش اسلاید انجام نشد: ' . htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            ));
        }
    }

    /**
     * حذف اسلاید
     */
    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $id = (int) $id;

        $slide = $this->sliderModel->find($id);

        if (!$slide) {
            die('اسلاید موردنظر پیدا نشد.');
        }

        if (!$this->sliderModel->delete($id)) {
            die('حذف اسلاید انجام نشد.');
        }

        $this->deleteImage($slide['image']);
        $this->deleteImage($slide['image_mobile']);

        $this->redirect();
    }

    /**
     * تغییر وضعیت اسلاید
     */
    public function changeStatus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $id = (int) $id;

        if (!$this->sliderModel->find($id)) {
            die('اسلاید موردنظر پیدا نشد.');
        }

        $this->sliderModel->changeStatus($id);

        $this->redirect();
    }

    /**
     * آپلود و اعتبارسنجی تصویر
     */
    private function uploadImage(
        string $field,
        bool $required = false
    ): ?string {
        if (
            !isset($_FILES[$field]) ||
            $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE
        ) {
            if ($required) {
                throw new \Exception('انتخاب تصویر اصلی الزامی است.');
            }

            return null;
        }

        $file = $_FILES[$field];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('خطا در آپلود تصویر.');
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \Exception('فایل آپلودشده معتبر نیست.');
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new \Exception('حجم تصویر نباید بیشتر از ۲ مگابایت باشد.');
        }

        $mimeType = mime_content_type($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            throw new \Exception(
                'فرمت تصویر باید JPG، PNG یا WEBP باشد.'
            );
        }

        if (!is_dir($this->uploadDir)) {
            if (!mkdir($this->uploadDir, 0755, true)) {
                throw new \Exception('امکان ایجاد پوشه تصاویر وجود ندارد.');
            }
        }

        if (!is_writable($this->uploadDir)) {
            throw new \Exception('پوشه تصاویر مجوز نوشتن ندارد.');
        }

        $fileName = bin2hex(random_bytes(16))
            . '.'
            . $allowedTypes[$mimeType];

        $destination = $this->uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \Exception('ذخیره تصویر در سرور ناموفق بود.');
        }

        return $fileName;
    }

    /**
     * حذف فایل تصویر
     */
    private function deleteImage(?string $fileName): void
    {
        if (empty($fileName)) {
            return;
        }

        $path = $this->uploadDir . basename($fileName);

        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * بازگشت به فهرست اسلایدها
     */
    private function redirect(): void
    {
        header('Location: ' . BASE_URL . '/admin/sliders');
        exit;
    }
}
