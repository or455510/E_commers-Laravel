<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\product;
use App\Models\categories;
use App\Models\card;
use App\Models\product_photo;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\categoriesController;
use App\Http\Controllers\reviewController;
use App\Http\Controllers\cartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [categoriesController::class, 'index']);
Route::get('/product/{id}', [categoriesController::class, 'show']);
Route::get('/404', function () {
    return view('404');
});
Route::get('/product{catid?}',[ProductController::class,'ProductController'] );
Route::get('/productTable',[ProductController::class,'productTable'] );
// Route::get('/Addproduct',[AddProductController::class,'AddProductController'] );

Route::match(['get', 'post'], '/Addproduct', [ProductController::class,'AddProductController'])->middleware('auth');

// Reviews Routes
Route::get('/reviews', [reviewController::class, 'review'])->name('reviews');
Route::post('/reviews', [reviewController::class, 'storeReview'])->name('review.submit');



Route::post('/storeproduct',[ProductController::class,'storeProductController']);
// Route::match(['get', 'post'], '/remove/{id}',[ProductController::class,'RemoveProduct']);
// Route::match(['get', 'post'], '/edit/{id}',[ProductController::class,'EditProduct']);
Route::delete('/remove/{id}', [ProductController::class, 'RemoveProduct'])->name('product.remove');
// Route::put('/edit/{id}', [ProductController::class, 'EditProduct'])->name('product.edit');
// عرض صفحة تعديل منتج
Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::get('/photo/{id}', [ProductController::class, 'photo'])->name('product.photo');
Route::post('/photo/{id}/add', [ProductController::class, 'addPhoto'])->name('product.addPhoto');

// تحديث بيانات المنتج بعد التعديل
Route::put('/update/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('/charts', [ProductController::class, 'charts']);

Route::get('/about', function () {
    return view('about');
});
Route::get('/dashbord', function () {
    return view('dashbord');
});
Route::get('/admin/index', function () {

    return'admin.dashboard';
})->middleware(['auth', 'checkrole']);


Route::get('/cart',[cartController::class,'cart'])->middleware('auth');
Route::get('/delcart/{cart_id}',[cartController::class,'delcart'])->middleware('auth');
Route::get('/checkout',[cartController::class,'checkout'])->middleware('auth');
Route::post('/storeOrder',[cartController::class,'storeOrder'])->middleware('auth');

Route::get('/addproducttocart/{product_id}',[cartController::class,'addproducttocart'])->middleware('auth');
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/shop/{category_id?}', function ($category_id = null) {
    $products = product::when($category_id, function ($query, $category_id) {
        return $query->where('category_id', $category_id);
    })->get();

    $categories = categories::all();
    return view('shop', ['products' => $products, 'categories' => $categories]);
});

Route::get('/news', function () {
    return view('news');
});
Route::get('/single_news', function () {
    return view('single_news');
});
Route::get('/single_product/{id}', function ($id) {
    $result = product::find($id);
    if (!$result) {
        abort(404);
    }

    $relatProduct = product::where('category_id', $result->category_id)
        ->where('id', '!=', $id)
        ->inRandomOrder()
        ->limit(3)
        ->get();

    return view('single_product', [
        'result' => $result,
        'relatProduct' => $relatProduct
    ]);
})->name('single_product'); // ✅ أضفنا اسم للـ route

Route::get('/search', function (Request $request)
{
    $searchKey = $request->input('searchkey');

    $result = Product::where('name', 'like', "%{$searchKey}%")
                     ->orWhere('text', 'like', "%{$searchKey}%")
                     ->paginate(9); // استخدم paginate بدلاً من get

    return view('product', compact('result'));
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
