
<?php

/** root/routes/web.php */

// --------------------------------------------------
// روت‌های بخش مشتری (فرانت اند)
// --------------------------------------------------

$router->get('/', 'App\Controllers\Frontend\HomeController@index');
$router->get('/products', 'App\Controllers\Frontend\ProductController@index');
$router->get('/product/{id}', 'App\Controllers\Frontend\ProductController@show');

$router->get('/about', 'App\Controllers\Frontend\AboutController@index');
$router->get('/shipping', 'App\Controllers\Frontend\ShippingController@index');
$router->get('/contact', 'App\Controllers\Frontend\ContactController@index');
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

// --------------------------------------------------
// روت‌های احراز هویت
// --------------------------------------------------

$router->get('/login','App\Controllers\Auth\AuthController@login');
$router->post('/login/authenticate','App\Controllers\Auth\AuthController@authenticate');

$router->get('/register','App\Controllers\Auth\AuthController@register');
$router->post('/register/store','App\Controllers\Auth\AuthController@store');

$router->post('/logout','App\Controllers\Auth\AuthController@logout',['auth']);

// --------------------------------------------------
// روت‌های بخش مدیریت
// دسترسی فقط برای مدیران واردشده
// --------------------------------------------------

$adminMiddleware = [
    'auth',
    ['role' => ['admin']]
];

// Dashboard
$router->get(
    '/admin/dashboard',
    'App\Controllers\Admin\DashboardController@index',
    $adminMiddleware
);


// --------------------------------------------------
// Categories
// --------------------------------------------------

$router->get(
    '/admin/categories',
    'App\Controllers\Admin\CategoryController@index',
    $adminMiddleware
);

$router->get(
    '/admin/categories/create',
    'App\Controllers\Admin\CategoryController@create',
    $adminMiddleware
);

$router->post(
    '/admin/categories/store',
    'App\Controllers\Admin\CategoryController@store',
    $adminMiddleware
);

$router->get(
    '/admin/categories/edit/{id}',
    'App\Controllers\Admin\CategoryController@edit',
    $adminMiddleware
);

$router->post(
    '/admin/categories/update/{id}',
    'App\Controllers\Admin\CategoryController@update',
    $adminMiddleware
);

$router->post(
    '/admin/categories/delete/{id}',
    'App\Controllers\Admin\CategoryController@delete',
    $adminMiddleware
);

$router->post(
    '/admin/categories/change-status/{id}',
    'App\Controllers\Admin\CategoryController@changeStatus',
    $adminMiddleware
);





// --------------------------------------------------
// Products
// --------------------------------------------------

$router->get(
    '/admin/products',
    'App\Controllers\Admin\ProductController@index',
    $adminMiddleware
);

$router->get(
    '/admin/products/index',
    'App\Controllers\Admin\ProductController@index',
    $adminMiddleware
);

$router->post(
    '/admin/products/store',
    'App\Controllers\Admin\ProductController@store',
    $adminMiddleware
);

$router->get(
    '/admin/products/edit/{id}',
    'App\Controllers\Admin\ProductController@edit',
    $adminMiddleware
);

$router->post(
    '/admin/products/update/{id}',
    'App\Controllers\Admin\ProductController@update',
    $adminMiddleware
);

$router->post(
    '/admin/products/delete/{id}',
    'App\Controllers\Admin\ProductController@delete',
    $adminMiddleware
);

$router->post(
    '/admin/products/change-status/{id}',
    'App\Controllers\Admin\ProductController@changeStatus',
    $adminMiddleware
);



// --------------------------------------------------
// Homepage Sliders
// --------------------------------------------------

$router->get(
    '/admin/sliders',
    'App\Controllers\Admin\SliderController@index',
    $adminMiddleware
);

$router->get(
    '/admin/sliders/create',
    'App\Controllers\Admin\SliderController@create',
    $adminMiddleware
);

$router->post(
    '/admin/sliders/store',
    'App\Controllers\Admin\SliderController@store',
    $adminMiddleware
);

$router->get(
    '/admin/sliders/edit/{id}',
    'App\Controllers\Admin\SliderController@edit',
    $adminMiddleware
);

$router->post(
    '/admin/sliders/update/{id}',
    'App\Controllers\Admin\SliderController@update',
    $adminMiddleware
);

$router->post(
    '/admin/sliders/delete/{id}',
    'App\Controllers\Admin\SliderController@delete',
    $adminMiddleware
);

$router->post(
    '/admin/sliders/change-status/{id}',
    'App\Controllers\Admin\SliderController@changeStatus',
    $adminMiddleware
);


// Orders
$router->get(
    '/admin/orders',
    'App\Controllers\Admin\OrderController@index',
    $adminMiddleware
);

$router->get(
    '/admin/orders/show/{id}',
    'App\Controllers\Admin\OrderController@show',
    $adminMiddleware
);

$router->post(
    '/admin/orders/update-status/{id}',
    'App\Controllers\Admin\OrderController@updateStatus',
    $adminMiddleware
);
