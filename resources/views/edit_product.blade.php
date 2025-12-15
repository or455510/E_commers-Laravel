@extends('layout.master')
@section('content')

<div class="container mt-5">
    <h3>Edit Product</h3>
    <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label>Description</label>
            <textarea name="text" class="form-control">{{ old('text', $product->text) }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label>Quantity</label>
            <input type="number" name="quntity" value="{{ old('quntity', $product->quntity) }}" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label>Category</label>
            <input type="number" name="category_id" value="{{ old('category_id', $product->category_id) }}" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label>Image</label><br>
            <img src="{{ asset('uploads/'.$product->img) }}" width="100" alt="">
            <input type="file" name="img" class="form-control mt-2">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/product" class="btn btn-secondary">Cancel</a>
    </form>
</div>

@endsection
