<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\product_photo;
use SimpleSoftwareIO\QrCode\Facades\QrCode;



class ProductController extends Controller
{
   public function ProductController($catid = null) {
    $result = product::when($catid, function ($query, $catid) {
        return $query->where('category_id', $catid);
    })->paginate(5);
    return view('product', ['result' => $result]);
}

public function productTable()
{
    // ✅ استخدم paginate بدل all()
    $result = Product::paginate(10);

    // ✅ توليد QR لكل منتج فقط أثناء العرض
    $productsWithQR = $result->map(function ($product) {
        $url = route('single_product', ['id' => $product->id]); // لينك المنتج
        $product->qr_code = QrCode::size(150)->generate($url); // توليد كود QR
        return $product;
    });

    // ✅ عرض المنتجات مع pagination
    return view('productTable', [
        'result' => $result, // بيفضل نستخدم الـ paginator هنا
        'productsWithQR' => $productsWithQR,
    ]);
}

public function addProductController() {
    return view('AddProduct');
}
 public function storeProductController(Request $request) {
    if ($request->isMethod('post')) {
        $validatedData = $request->validate([
            'name' => 'required|unique:products|string|max:50',
            'text' => 'required|string',
            'price' => 'required|numeric',
            'quntity' => 'required|integer',
            'img' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'category_id' => 'required|integer',
        ]);

        // Create a new product using the validated data
        $product = new product();
        $product->name = $validatedData['name'];
        $product->text = $validatedData['text'];
        $product->price = $validatedData['price'];
        $product->quntity = $validatedData['quntity'];
$product->category_id = $request->input('category_id', 1); // Default to category 1 if not provided
if ($request->hasFile('img')) {
    $file = $request->file('img');
    $filename = time().'_'.$file->getClientOriginalName();
    $file->move(public_path('uploads'), $filename);
    $product->img = $filename;
}
$product->save();

// Now $product->id is set, so we can generate the correct route
$product->qr_code = route('single_product', $product->id);
$product->save();

return redirect('/Addproduct')->with('success', 'Product added successfully!');
    }
    return redirect('/')->with('error', 'Invalid request method.');
}
// public function RemoveProduct(Request $request) {
//     $productId = $request->input('product_id');
//     $product = product::find($productId);
//     if ($product) {
//         $product->delete();
//         return redirect('/product')->with('success', 'Product removed successfully!');
//     } else {
//         return redirect('/')->with('error', 'Product not found.');
//     }

// }
public function RemoveProduct($id) {
    $product = product::find($id);
    if ($product) {
        $product->delete();
        return redirect('/product')->with('success', 'Product removed successfully!');
    } else {
        return redirect('/product')->with('error', 'Product not found.');
    }
}
// public function photo($id) {
//     $product = product::find($id);
//  $product_imges=product_photo::where('product_id',$id)->get();
//     return view('photo', ['product'=>$product,'productimges'=>$product_imges]);

//     $product = product_photo::find($id);

//     $validatedData = $request->validate([
//         'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048' . $product->id,
//     ]);


//     if ($request->hasFile('img')) {
//         $file = $request->file('img');
//         $filename = time().'_'.$file->getClientOriginalName();
//         $file->move(public_path('uploads'), $filename);
//         $product->img = $filename;
//     }

//     $product->save();

//     return redirect('/product')->with('success', 'Product updated successfully!');
// }




// public function EditProduct(Request $request) {
//     $productId = $request->input('product_id');
//     $product = product::find($productId);
//     if ($product) {
//         // Update product details based on request data
//         $product->name = $request->input('name', $product->name);
//         $product->text = $request->input('text', $product->text);
//         $product->price = $request->input('price', $product->price);
//         $product->quntity = $request->input('quntity', $product->quntity);
//         // Add more fields as necessary

//         $product->save();
//         return redirect('/product')->with('success', 'Product updated successfully!');
//     } else {
//         return redirect('/product')->with('error', 'Product not found.');
//     }
// }
// عرض صفحة تعديل المنتج
public function edit($id)
{
    $product = product::find($id);
    return view('edit_product', compact('product'));
}

// تحديث بيانات المنتج
public function update(Request $request, $id)
{
    $product = product::find($id);
    if (!$product) {
        return redirect('/product')->with('error', 'Product not found.');
    }


    $validatedData = $request->validate([
        'name' => 'required|string|max:50|unique:products,name,' . $product->id,
        'text' => 'required|string',
        'price' => 'required|numeric',
        'quntity' => 'required|integer',
        'category_id' => 'required|integer',
        'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    $product->name = $validatedData['name'];
    $product->text = $validatedData['text'];
    $product->price = $validatedData['price'];
    $product->quntity = $validatedData['quntity'];
    $product->category_id = $validatedData['category_id'];

    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads'), $filename);
        $product->img = $filename;
    }

    $product->save();

    return redirect('/product')->with('success', 'Product updated successfully!');
}

public function addPhoto(Request $request, $id)
{
    $request->validate([
        'img' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ]);

    $file = $request->file('img');
    $filename = time().'_'.$file->getClientOriginalName();
    $file->move(public_path('uploads'), $filename);

    // حفظ الصورة في جدول product_photos
    $photo = new product_photo();
    $photo->product_id = $id;
    $photo->imgesPath = $filename;
    $photo->save();

    return redirect()->route('product.photo', $id)->with('success', 'تمت إضافة الصورة بنجاح!');
}
public function photo($id)
{
    $product = product::findOrFail($id);
    $product_imges = product_photo::where('product_id', $id)->get();


return view("photo", compact("product", "product_imges", "id"));
}

    public function charts()
    {
        // هنجلب كل المنتجات من قاعدة البيانات
        $result = Product::select('id', 'name', 'price', 'quntity', 'category_id')->get();

        // نرسلها للواجهة
        return view('charts', compact('result'));

    }


}
