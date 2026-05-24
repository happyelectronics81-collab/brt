<?php

use App\Controllers\AccountController;
use App\Controllers\Admin\CouponController as AdminCouponController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\FaqController as AdminFaqController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\SettingController as AdminSettingController;
use App\Controllers\Admin\TicketController as AdminTicketController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\DownloadController;
use App\Controllers\HomeController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;
use App\Controllers\SupportController;
use App\Core\Router;

$r = new Router();

// Public site
$r->get('/',                   [HomeController::class, 'index']);
$r->get('/products',           [ProductController::class, 'index']);
$r->get('/products/{slug}',    [ProductController::class, 'show']);
$r->get('/faq',                [HomeController::class, 'faq']);
$r->get('/contact',            [SupportController::class, 'showContact']);
$r->post('/contact',           [SupportController::class, 'submitContact'], ['csrf']);

// Auth
$r->get('/login',              [AuthController::class, 'showLogin'], ['guest']);
$r->post('/login',             [AuthController::class, 'login'], ['csrf', 'guest']);
$r->get('/signup',             [AuthController::class, 'showSignup'], ['guest']);
$r->post('/signup',            [AuthController::class, 'signup'], ['csrf', 'guest']);
$r->get('/forgot',             [AuthController::class, 'showForgot'], ['guest']);
$r->post('/forgot',            [AuthController::class, 'forgot'], ['csrf', 'guest']);
$r->get('/reset/{token}',      [AuthController::class, 'showReset'], ['guest']);
$r->post('/reset',             [AuthController::class, 'reset'], ['csrf', 'guest']);
$r->post('/logout',            [AuthController::class, 'logout'], ['csrf']);

// Cart
$r->get('/cart',               [CartController::class, 'index']);
$r->post('/cart/add',          [CartController::class, 'add'], ['csrf']);
$r->post('/cart/update',       [CartController::class, 'update'], ['csrf']);
$r->post('/cart/remove',       [CartController::class, 'remove'], ['csrf']);
$r->post('/cart/coupon',       [CartController::class, 'applyCoupon'], ['csrf']);
$r->post('/cart/coupon/clear', [CartController::class, 'clearCoupon'], ['csrf']);

// Checkout
$r->get('/checkout',           [CheckoutController::class, 'index'], ['auth']);
$r->post('/checkout',          [CheckoutController::class, 'place'], ['csrf', 'auth']);
$r->get('/checkout/success/{order}', [CheckoutController::class, 'success'], ['auth']);

// Account
$r->get('/account',            [AccountController::class, 'profile'], ['auth']);
$r->post('/account/profile',   [AccountController::class, 'updateProfile'], ['csrf', 'auth']);
$r->post('/account/password',  [AccountController::class, 'updatePassword'], ['csrf', 'auth']);
$r->get('/account/orders',     [OrderController::class, 'index'], ['auth']);
$r->get('/account/orders/{id}',[OrderController::class, 'show'], ['auth']);
$r->get('/account/orders/{id}/invoice', [OrderController::class, 'invoice'], ['auth']);

// Downloads
$r->get('/download/{token}',   [DownloadController::class, 'serve']);

// Admin
$r->get('/admin',                       [AdminDashboardController::class, 'index'], ['admin']);
$r->get('/admin/products',              [AdminProductController::class, 'index'], ['admin']);
$r->get('/admin/products/new',          [AdminProductController::class, 'create'], ['admin']);
$r->post('/admin/products',             [AdminProductController::class, 'store'], ['csrf', 'admin']);
$r->get('/admin/products/{id}/edit',    [AdminProductController::class, 'edit'], ['admin']);
$r->post('/admin/products/{id}',        [AdminProductController::class, 'update'], ['csrf', 'admin']);
$r->post('/admin/products/{id}/delete', [AdminProductController::class, 'destroy'], ['csrf', 'admin']);
$r->get('/admin/orders',                [AdminOrderController::class, 'index'], ['admin']);
$r->get('/admin/orders/{id}',           [AdminOrderController::class, 'show'], ['admin']);
$r->post('/admin/orders/{id}/refund',   [AdminOrderController::class, 'refund'], ['csrf', 'admin']);
$r->get('/admin/users',                 [AdminUserController::class, 'index'], ['admin']);
$r->post('/admin/users/{id}/toggle',    [AdminUserController::class, 'toggleBlock'], ['csrf', 'admin']);
$r->get('/admin/users/{id}',            [AdminUserController::class, 'show'], ['admin']);
$r->get('/admin/coupons',               [AdminCouponController::class, 'index'], ['admin']);
$r->get('/admin/coupons/new',           [AdminCouponController::class, 'create'], ['admin']);
$r->post('/admin/coupons',              [AdminCouponController::class, 'store'], ['csrf', 'admin']);
$r->post('/admin/coupons/{id}/delete',  [AdminCouponController::class, 'destroy'], ['csrf', 'admin']);
$r->get('/admin/tickets',               [AdminTicketController::class, 'index'], ['admin']);
$r->get('/admin/tickets/{id}',          [AdminTicketController::class, 'show'], ['admin']);
$r->post('/admin/tickets/{id}/reply',   [AdminTicketController::class, 'reply'], ['csrf', 'admin']);
$r->get('/admin/faqs',                  [AdminFaqController::class, 'index'], ['admin']);
$r->post('/admin/faqs',                 [AdminFaqController::class, 'store'], ['csrf', 'admin']);
$r->post('/admin/faqs/{id}/update',     [AdminFaqController::class, 'update'], ['csrf', 'admin']);
$r->post('/admin/faqs/{id}/delete',     [AdminFaqController::class, 'destroy'], ['csrf', 'admin']);
$r->get('/admin/settings',              [AdminSettingController::class, 'index'], ['admin']);
$r->post('/admin/settings',             [AdminSettingController::class, 'update'], ['csrf', 'admin']);
$r->get('/admin/reports',               [AdminDashboardController::class, 'reports'], ['admin']);

return $r;
