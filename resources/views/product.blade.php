@extends('layout.master')
@section('content')
    <!-- product section -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Products</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>

            <div class="row">

                @foreach ($result as $product)
                <a href="/single_product/{{$product->id}}">
                                        <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <img src="/uploads/{{ $product->img }}" alt=""
                                    style="max-height: 250px;min-height: 250px;">
                            </div>
                            <h3>{{ $product->name }}</h3>
                            <p class="product-price"><span>Per Kg</span> {{ $product->price }}$ </p>

                            @if(Auth::user()&& Auth::user()->role === 'admin')
                            <form method="POST" action="{{ route('product.remove', $product->id) }}">
                                @csrf()
                                @method('DELETE')
                                <button class="btn btn-danger">Remove</button>
                            </form>

                            <form method="GET" action="{{ route('product.edit', $product->id) }}">
                                <button class="btn btn-warning">Edit</button>
                            </form>
                            <form method="GET" action="{{ route('product.photo', $product->id) }}">
                                <button class="btn btn-warning">add photo</button>
                            </form>
                            @endif
                            <a href=" /addproducttocart/{{ $product->id }}" class="cart-btn" ><i class="fas fa-shopping-cart" ></i> Add to Cart</a>

                        </div>
                    </div>
                </a>
                @endforeach


            </div>
        </div>
        <div class="d-flex justify-content-center">
            {{ $result->links() }}

        </div>
    </div>
    <!-- end product section -->

    <style>
        svg {
            height: 50px;
        }
    </style>
@endsection
