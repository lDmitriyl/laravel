<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\Admin\IndexController as AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\WorkController;
use App\Http\Controllers\Admin\GalleryWorkController;
use App\Http\Controllers\Admin\PropertyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SkuController;
use App\Http\Controllers\Admin\PropertyOptionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TelegramController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

require __DIR__.'/auth.php';




Route::group([
    'prefix' => 'admin',
    'middleware'=> 'admin'
], function (){
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::resource('skus/{sku}/products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('works', WorkController::class);
    Route::resource('galleryWorks', GalleryWorkController::class);
    Route::resource('properties', PropertyController::class);
    Route::resource('/skus', SkuController::class);
    Route::resource('properties/{property}/property-options', PropertyOptionController::class);

    Route::get('/delete-img/{product}/{skuId}/{img}', [ProductController::class, 'deleteImg'])->name('delete.img');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [OrderController::class, 'orderShow'])->name('order-show');

});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::group(['prefix' => 'cart'], function (){

    Route::get('/', [CartController::class, 'getCart'])->name('cart');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/addToCart/{product}', [CartController::class, 'addToCart'])->name('addToCart');
    Route::post('/updateCart', [CartController::class, 'updateCart'])->name('updateCart');
    Route::post('/cartConfirm', [CartController::class, 'cartConfirm'])->name('cartConfirm');
    Route::post('/remove/{product}', [CartController::class, 'removeOneProductFromCart'])->name('removeOneProduct');
    Route::post('/removeProduct/{product}', [CartController::class, 'removeProductFromCart'])->name('removeFromCart');


});

Route::get('/catalog', [IndexController::class, 'showCatalog'])->name('catalog');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/works', [IndexController::class, 'ourWorks'])->name('ourWorks');
Route::get('/services', [IndexController::class, 'services'])->name('services');
Route::get('/services/{serviceCode}', [IndexController::class, 'showService'])->name('service');
Route::post('/toTelegram', [TelegramController::class, 'toTelegram'])->name('toTelegram');
Route::get('/{categoryCode}', [IndexController::class, 'showCategory'])->name('category');
Route::get('/{category}/{productCode}', [IndexController::class, 'showProduct'])->name('product');
Route::get('/', [IndexController::class, 'index'])->name('home');






