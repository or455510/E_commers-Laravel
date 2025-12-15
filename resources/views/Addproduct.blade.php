@php
use App\Models\categories;
    $categories = categories::all();
@endphp
@extends('layout.master')
@section('content')
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3><span class="orange-text">Add</span> Products</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
					</div>
				</div>
			</div>

			<div class="row col-lg-8 offset-lg-2  mb-150" width="250%">

	                <div class="contact-form" width="100%">
						<form method="POST" action="/storeproduct" id="fruitkha-contact" enctype="multipart/form-data" onSubmit="return valid_datas( this );">
                            @csrf()
                            <input type="hidden" name="token" value="FsWga4&@f6aw" />

							<p>
								<input type="text" placeholder="Name" name="name" id="name" value="{{ old('name') }}">
                                <span>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </span>
								<input type="text" placeholder="text" name="text" id="text" value="{{ old('text') }}">
                                <span>
                                    @error('text')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </span>
							</p>
							<p class="d-flex">
								<input class="w-50%" type="number" placeholder="price" name="price" id="price" value="{{ old('price') }}">
                                <span>
                                    @error('price')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </span>
								<input class="w-50%" type="number" placeholder="quntity" name="quntity" id="quntity" value="{{ old('quntity') }}">
                                <span>
                                    @error('quntity')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </span>
								{{-- <input class="w-50%" type="number" placeholder="category" name="category_id" id="category_id"> --}}
                                <select class="w-50%" name="category_id" id="category_id">
                                    <option value="" disabled selected>القسم</option>
                                    @foreach($categories as $category)

                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <span>
                                    @error('category_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </span>
							</p>
                            <p>
                                <input type="file" placeholder="image" name="img" id="img" >
                                <span>
                                    @error('img')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </span>
                            </p>
                            <input type="hidden" name="token" value="FsWga4&@f6aw" />
							<p><input type="submit" value="Submit"></p>
						</form>
					</div>
			</div>
		</div>
	</div>


@endsection
