<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\categories;
use App\Models\Product; // لازم تضيف الموديل لو هتستخدمه
use App\Models\Review; // ✅ جلب موديل المراجعات

class categoriesController extends Controller
{
    // ✅ الدالة الرئيسية لعرض الصفحة
    public function index()
    {
        // لو المستخدم داخل بحسابه
        if (Auth::check()) {
            $result = categories::all();
        } else {
            $result = categories::take(3)->get();
        }

        // تحديد وقت انتهاء العرض (مثلاً آخر السنة)
        $targetDate = '2025-12-31 23:59:59';

        // إرسال البيانات للـ view
          $reviews = Review::all(); // ✅ جلب المراجعات
    return view('index_2', compact('result', 'targetDate', 'reviews'));
    }

    // ✅ عرض منتج محدد (لو عندك صفحة منتج)
    public function show($id)
    {
        $product = Product::find($id);

        // تأكد إن المنتج موجود
        if (!$product) {
            abort(404);
        }

        // التاريخ الهدف (لو مخزن في قاعدة البيانات)
        $targetDate = $product->offer_end_date ?? '2025-12-31 23:59:59';

        // ممكن تجيب كمان التصنيفات للعرض
        $result = categories::take(3)->get();

        return view('index_2', compact('result', 'targetDate'));
    }

// ✅ عرض صفحة الإحصائيات (لو عندك صفحة إحصائيات)
    public function showCharts()
    {
        $result = categories::all();

        return view('charts', compact('result'));
    }
        // عرض جميع المراجعات
    public function review()
    {
        $reviews = Review::all();
        return view('reviews', compact('reviews'));
    }
}
