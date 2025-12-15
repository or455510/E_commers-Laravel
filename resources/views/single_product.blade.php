@extends('layout.master')
@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>See more Details</p>
                        <h1>Single Product</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- single product -->
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="single-product-img">
                        <img src="uploads/{{ $result->img }}" alt="">
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>{{ $result->name }}</h3>
                        <p class="single-product-pricing"><span>Per Kg</span> ${{ $result->price }}</p>
                        <p>{{ $result->text }}</p>
                        <div class="single-product-form">
                            <form action="index.html">
                                <input type="number" placeholder="0">
                            </form>
                            <a href=" /addproducttocart/{{ $result->id }}" class="cart-btn"><i
                                    class="fas fa-shopping-cart"></i> Add to Cart</a>
                            <p><strong>Categories: </strong>{{ $result->category_id }}</p>
                        </div>
                        <h4>Share:</h4>
                        <ul class="product-share">
                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                            <li><a href=""><i class="fab fa-google-plus-g"></i></a></li>
                            <li><a href=""><i class="fab fa-linkedin"></i></a></li>
                        </ul>
                        <h2>كود الـ QR</h2>
                        <div class="qr-code">
                            @php
                                $qrText =
                                    $result->qr_code ?? 'Product ID: ' . $result->id . ' | Name: ' . $result->name;
                            @endphp

                            <div class="qr-code">
                                {!! QrCode::size(200)->generate($qrText) !!}
                            </div>
                        </div>
                        <br><br>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- end single product -->

    <!-- more products -->
    <div class="more-products mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Related</span> Products</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>
            <div class="row">

@foreach ($relatProduct as $product)

                                        <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                 <img src="/uploads/{{ $product->img }}" alt="{{ $product->name }}" style="max-height: 250px;min-height: 250px;">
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

                @endforeach


            </div>
        </div>
{{-- <div class="d-flex justify-content-center">
    {{ $relatProduct->links() }}
</div> --}}
    </div>
    <!-- end product section -->

    <style>
        svg {
            height: 50px;
        }
    </style>


            </div>
        </div>
    </div>
    <!-- end more products -->

    <!-- logo carousel -->
    <div class="logo-carousel-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="logo-carousel-inner">
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/1.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/2.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/3.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/4.png" alt="">
                        </div>
                        <div class="single-logo-item">
                            <img src="assets/img/company-logos/5.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end logo carousel -->
@endsection
