<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserProductController;



Route::get('/', fn () => redirect('/products'));

// USER SIDE (NO AUTH)
Route::get('/products', [UserProductController::class, 'index'])
    ->name('user.products');

Route::get('/user/products/{product}', [UserProductController::class, 'show'])
    ->name('user.products.show');
    
    Route::get('/storage-link', function (){
        $targetFolder = storage_path('app/public');
        $linkFolder = $_SERVER['DOCUMENT_ROOT'] . '/storage';
        symlink($targetFolder, $linkFolder);
    });



Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});
Route::middleware(['auth', 'admin'])->group(function () {

    // Products Routes

    Route::get('/addproducts', function () {
        return view(view: 'products.addproducts');
    })->name('addproducts');


    Route::get('/deletedproducts', function () {
        return view(view: 'products.deletedproducts');
    })->name('products.deletedproducts');


    Route::get('/disabledproducts', function () {
        return view(view: 'products.disabledproducts');
    })->name('disabledproducts');

    //Commission Routes

    Route::get('/unpaidcommission', function () {
        return view(view: 'commission.unpaid');
    })->name(name: 'unpaidcommission');

    Route::get('/paidcomission', function () {
        return view(view: 'commission.paid');
    })->name(name: 'paidcomission');

    //Products Store Route
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');

//Active Product Route
Route::get('/activeproducts', [ProductController::class, 'active'])->name('activeproducts');

//Delete Products Route

// Active / Disable toggle routes
Route::get('/disabledproducts', [ProductController::class, 'disabledProducts'])->name('disabledproducts');
Route::post('/products/{id}/disable', [ProductController::class, 'disable'])->name('products.disable');
Route::post('/products/{id}/enable', [ProductController::class, 'activate'])->name('products.activate');

// Deleted Products Page
Route::get('/deletedproducts', [ProductController::class, 'deletedProducts'])->name('deletedproducts');

// Delete Product (Soft Delete)
Route::delete('/products/{product}/delete', [ProductController::class, 'destroy'])->name('products.destroy');

// Restore Deleted Product
Route::post('/products/{id}/restore', [ProductController::class, 'restore'])
    ->name('products.restore');

// Permanently Delete Product
Route::delete('/products/{id}/force-delete', [ProductController::class, 'forceDelete'])
    ->name('products.forceDelete');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// Edit Product
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
    ->name('products.edit');

// Update Product
Route::put('/products/{product}', [ProductController::class, 'update'])
    ->name('products.update');





//Orders Routes


Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
Route::get('/allorders', [OrderController::class, 'index'])->name('allorders');
Route::get('/ordered', [OrderController::class, 'ordered'])->name('ordered');
Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::get('/reviewed', [OrderController::class, 'reviewedOrders'])->name('reviewed');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/refunded', [OrderController::class, 'refundedOrders'])->name('refunded');
Route::get('/completed', [OrderController::class, 'completedOrders'])->name('completed');
Route::get('/canceled', [OrderController::class, 'canceledOrders'])->name('canceled');
Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');
    
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
    ->name('orders.edit');
Route::put('/orders/{order}', [OrderController::class, 'update'])
    ->name('orders.update');

    Route::get('/addorders', function () {
    return view('orders.addorders');
})->name('addorders');


Route::get('/deleted', [OrderController::class, 'deletedOrders'])->name('deleted');
Route::delete('/orders/{id}/force-delete', [OrderController::class, 'forceDelete'])
    ->name('orders.forceDelete');


Route::get('/onhold', [OrderController::class, 'onHoldOrders'])->name('onhold');
Route::get('/scamed', [OrderController::class, 'scamedOrders'])->name('scamed');


//Comission Routes

Route::get('/unpaidcommission', [OrderController::class, 'unpaidCommissions'])->name('unpaidcommission');
Route::patch('/commissions/{order}/status', [OrderController::class, 'updateCommissionStatus'])->name('commissions.updateStatus');
Route::get('/paidcommission', [OrderController::class, 'paidCommissions'])
    ->name('paidcommission');

//Dashboard Routes

Route::get('/dashboard', [DashboardController::class, 'ordersDashboard'])->name('dashboard');

Route::get('/dashboard/orders', [DashboardController::class, 'ordersDashboard'])->name('orders.dashboard');
});


require __DIR__ . '/auth.php';
