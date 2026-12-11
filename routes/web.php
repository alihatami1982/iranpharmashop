<?php
/** root\Router\web.php */

// روت‌های بخش مشتری (Frontend)
$router->get('/', 'App\Controllers\Frontend\HomeController@index');
$router->get('/products', 'App\Controllers\Frontend\ProductController@index');
$router->get('/product/{id}', 'App\Controllers\Frontend\ProductController@show');

// صفحه درباره ما
$router->get('/about', 'App\Controllers\Frontend\AboutController@index');
// صفحه رویه ارسال سفارش
$router->get('/shipping', 'App\Controllers\Frontend\ShippingController@index');
// مسیر نمایش صفحه تماس
$router->get('/contact', 'App\Controllers\Frontend\ContactController@index');
// مسیر پردازش فرم (حتماً POST باشد)
$router->post('/contact/send', 'App\Controllers\Frontend\ContactController@send');

// Cart
$router->get('/cart', 'App\Controllers\Frontend\CartController@index');
$router->post('/cart/add', 'App\Controllers\Frontend\CartController@add');
$router->post('/cart/update', 'App\Controllers\Frontend\CartController@update');
$router->post('/cart/remove', 'App\Controllers\Frontend\CartController@remove');

// Checkout
$router->get('/checkout', 'App\Controllers\Frontend\CheckoutController@index');
$router->post('/checkout/process', 'App\Controllers\Frontend\CheckoutController@process');
$router->get('/checkout/success', 'App\Controllers\Frontend\CheckoutController@success');





// روت‌های بخش مدیریت
$router->get('/admin/dashboard', 'App\Controllers\Admin\DashboardController@index');

// مدیریت دسته ها (Admin/categories)
$router->get('/admin/categories', 'App\Controllers\Admin\CategoryController@index');
$router->get('/admin/categories/create', 'App\Controllers\Admin\CategoryController@create'); 
$router->post('/admin/categories/store', 'App\Controllers\Admin\CategoryController@store');
// $router->get('/admin/categories/delete/{id}', 'App\Controllers\Admin\CategoryController@delete');
// ویرایش دسته‌بندی
$router->get('/admin/categories/edit/{id}', 'App\Controllers\Admin\CategoryController@edit');
$router->post('/admin/categories/update/{id}', 'App\Controllers\Admin\CategoryController@update');

// حذف دسته‌بندی - تغییر از GET به POST
$router->post('/admin/categories/delete/{id}', 'App\Controllers\Admin\CategoryController@delete');

// تغییر وضعیت دسته‌بندی
$router->post('/admin/categories/change-status/{id}', 'App\Controllers\Admin\CategoryController@changeStatus');

// روت‌های محصولات
$router->get('/admin/products', 'App\Controllers\Admin\ProductController@index');
$router->get('/admin/products/index', 'App\Controllers\Admin\ProductController@index');
$router->post('/admin/products/store', 'App\Controllers\Admin\ProductController@store');

// برای نمایش فرم ویرایش (باید آی دی محصول را بگیرد)
$router->get('/admin/products/edit/{id}', 'App\Controllers\Admin\ProductController@edit');

// برای عملیات ذخیره تغییرات (ارسال داده‌ها از فرم ویرایش)
$router->post('/admin/products/update/{id}', 'App\Controllers\Admin\ProductController@update');

// (اختیاری اما لازم) برای حذف محصول
$router->post('/admin/products/delete/{id}', 'App\Controllers\Admin\ProductController@delete');

// روت برای غیرفعال‌سازی محصول و فعال‌سازی مجدد تا محصول دوباره در فروشگاه نمایش داده شود.
$router->post('/admin/products/change-status/{id}', 'App\Controllers\Admin\ProductController@changeStatus');


// روت‌های مدیریت سفارش‌ها
$router->get('/admin/orders', 'App\Controllers\Admin\OrderController@index');
$router->get('/admin/orders/show/{id}', 'App\Controllers\Admin\OrderController@show');
$router->post('/admin/orders/update-status/{id}', 'App\Controllers\Admin\OrderController@updateStatus');