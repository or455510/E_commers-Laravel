@extends('layout.master')

@section('content')

    <h2>{{ $product->name }}</h2>

    <h4>📸 صور المنتج:</h4>

    @if($product_imges->isEmpty())
        <p>لا توجد صور لهذا المنتج.</p>
    @else
        <div style="display: flex; gap:15px; flex-wrap:wrap;">
            @foreach ($product_imges as $item)
                <div>
                    <img src="{{ asset('uploads/'.$item->imgesPath) }}" alt="" width="200" style="border:1px solid #ddd; border-radius:8px;">
                </div>
            @endforeach
        </div>
    @endif

    <hr>

    <h4>➕ أضف صورة جديدة:</h4>
<form action="{{ route('product.addPhoto', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="img" required>
    <button type="submit">رفع الصورة</button>
</form>


@endsection
