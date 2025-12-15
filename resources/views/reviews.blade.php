@extends('layout.master')

@section('content')
    <div class="contact-form">
        <form method="POST" action="{{ route('review.submit') }}">
            @csrf

            <p>
                <input type="text" placeholder="Name" name="name" id="name" required>
                <input type="email" placeholder="Email" name="email" id="email" required>
            </p>
            <p>
                <input type="tel" placeholder="Phone" name="phone" id="phone" required>
                <input type="text" placeholder="Subject" name="subject" id="subject" required>
            </p>
            <p>
                <textarea name="message" id="message" cols="30" rows="10" placeholder="Message" required></textarea>
            </p>
            <p><input type="submit" value="Submit"></p>
        </form>
    </div>

    {{-- =========================== --}}

    {{-- <div class="testimonail-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1 text-center">


                <div class="testimonial-sliders">


                    @foreach ($reviews as $review)
                        <div class="single-testimonial-slider">
                            <div class="client-avater">

                                <img src="assets/img/avaters/avatar1.png" alt="">
                            </div>
                            <div class="client-meta">
                                <h3>{{ $review->name }} <span>{{ $review->subject }}</span></h3>
                                <p class="testimonial-body">
                                    "{{ $review->message }}"
                                </p>
                                <div class="last-icon">
                                    <i class="fas fa-quote-right"></i>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

            </div>
        </div>
    </div>
</div> --}}
    <!-- testimonail-section -->
    <div class="testimonail-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1 text-center">
                    <div class="testimonial-sliders">
                        @foreach ($reviews as $review)
                            <div class="single-testimonial-slider">
                                <div class="client-avater">
                                    <img src="assets/img/newuser.jpeg" alt="">
                                </div>
                                <div class="client-meta">
                                    <h3>{{ $review->name }} <span>{{ $review->subject }}</span></h3>
                                    <p class="testimonial-body">
                                        "{{ $review->message }}"
                                    </p>
                                    <div class="last-icon">
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end testimonail-section -->
@endsection
