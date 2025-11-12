<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\WarrantyClaimController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\WarrantyPolicyController;
use App\Http\Controllers\Cart\CartController;
use App\Http\Controllers\Warranty\WarrantyController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
| File này chứa toàn bộ các tuyến đường (routes) web cho ứng dụng của bạn.
| Laravel tự động tải file này qua RouteServiceProvider.
| Tất cả các route ở đây sẽ sử dụng middleware "web" (hỗ trợ session, csrf, v.v).
|
| Mình chia làm 3 nhóm chính:
| 1. ADMIN ROUTES (phần quản trị)
| 2. CART ROUTES (giỏ hàng người dùng)
| 3. WARRANTY PAGE (trang bảo hành dành cho khách hàng)
|--------------------------------------------------------------------------
*/


// ======================================================================
// 1️⃣ ADMIN ROUTES - nhóm route cho phần quản trị hệ thống
// ======================================================================
Route::prefix('admin')           // URL bắt đầu bằng /admin
    ->name('admin.')             // Tất cả route trong nhóm này có tiền tố "admin."
    ->group(function () {

        // Trang dashboard (thống kê)
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD sản phẩm
        Route::resource('products', ProductController::class);

        // CRUD đơn hàng
        Route::resource('orders', OrderController::class);

        // CRUD yêu cầu bảo hành (dành cho admin xem/xử lý)
        Route::resource('warranty', WarrantyClaimController::class);

        // Quản lý người dùng (chỉ các chức năng cần thiết)
        Route::resource('users', UserController::class)
            ->only(['index', 'edit', 'update']);

        // Chính sách bảo hành
        Route::resource('warranty_policies', WarrantyPolicyController::class)
            ->only(['index', 'store', 'destroy']);

        // Cấu hình hệ thống
        Route::match(['get', 'post'], 'settings', [SettingController::class, 'index'])
            ->name('settings');
        Route::post('settings/update', [SettingController::class, 'update'])
            ->name('settings.update');

        // Báo cáo doanh thu theo năm
        Route::get('reports/sales/{year?}', [DashboardController::class, 'salesReport'])
            ->name('reports.sales')
            ->where('year', '[0-9]{4}'); // chỉ chấp nhận 4 chữ số (VD: 2025)
    });



// ======================================================================
// 2️⃣ CART ROUTES - nhóm route cho phần giỏ hàng của người dùng
// ======================================================================
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');     // Trang hiển thị giỏ hàng
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update'); // Cập nhật số lượng sản phẩm
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove'); // Xóa sản phẩm khỏi giỏ hàng



// ======================================================================
// 3️⃣ WARRANTY PAGE - trang bảo hành cho khách hàng (frontend)
// ======================================================================
// Khi người dùng nhấn vào "Bảo Hành" trên menu → Laravel điều hướng đến đây
// Controller: app/Http/Controllers/WarrantyController.php
// View: resources/views/warranty.blade.php
Route::get('/warranty', [WarrantyController::class, 'index'])->name('warranty.index');
