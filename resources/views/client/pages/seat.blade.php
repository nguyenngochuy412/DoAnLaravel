@extends('client.layout.master')

@section('content')

<!-- ==========Banner-Section========== -->
<section class="details-banner hero-area bg_img seat-plan-banner" data-background="{{ asset('client/images/banner/banner04.jpg') }}">
    <div class="container">
        <div class="details-banner-wrapper">
            <div class="details-banner-content style-two">
                <h3 class="title">Venus</h3>
                <div class="tags">
                    <a href="#0">City Walk</a>
                    <a href="#0">English - 2D</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==========Banner-Section========== -->

<!-- ==========Page-Title========== -->
<section class="page-title bg-one">
    <div class="container">
        <div class="page-title-area">
            <div class="item md-order-1">
                <a href="movie-ticket-plan.html" class="custom-button back-button">
                    <i class="flaticon-double-right-arrows-angles"></i>back
                </a>
            </div>
            <div class="item">
                <h5 class="title">05:00</h5>
                <p>Mins Left</p>
            </div>
        </div>
    </div>
</section>
<!-- ==========Page-Title========== -->

<!-- ==========Movie-Section========== -->
<div class="seat-plan-section padding-bottom padding-top">
    <div class="container">
        <div class="screen-area">
            <h4 class="screen">screen</h4>
            <div class="screen-thumb">
                <img src="{{ asset('client/images/movie/screen-thumb.png') }}" alt="movie">
            </div>
            <h5 class="subtitle">Ghe don</h5>
            @foreach ($single as $single)
                <div class="screen-wrapper">
                    <ul class="seat-area">
                        <li class="seat-line">
                            <span>{{ $single->row }}</span>
                            <ul class="seat--area">
                                <li class="front-seat">
                                    @foreach ($single->chairs as $chairs)
                                        @if($chairs->status == 1)
                                            <li class="single-seat seat-free" data-url="{{ route('client.cart.add.item', ['id' => $chairs->id]) }}">
                                                <img src="{{ asset('client/images/movie/seat01-free.png') }}" alt="seat">
                                                <span class="sit-num">{{ $chairs->name }}</span>
                                            </li>
                                        @else
                                            <li class="single-seat seat-booked">
                                                <img src="{{ asset('client/images/movie/seat01.png') }}" alt="seat">
                                                <span class="sit-num">{{ $chairs->name }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </li>
                            </ul>
                            <span>{{ $single->row }}</span>
                        </li>
                    </ul>
                </div>
            @endforeach
            <h5 class="subtitle">Ghe doi</h5>
            @foreach ($double as $double)
                <div class="screen-wrapper">
                    <ul class="seat-area couple">
                        <li class="seat-line">
                            <span>{{ $double->row }}</span>
                            <ul class="seat--area">
                                <li class="front-seat">
                                    @foreach($double->chairs as $chairs)
                                        @if($chairs->status == 1)
                                            <li class="single-seat seat-free-two" data-url="{{ route('client.cart.add.item', ['id' => $chairs->id]) }} ">
                                                <img src="{{ asset('client/images/movie/seat02-free.png') }}" alt="seat">
                                                <span class="sit-num">{{ $chairs->name }}</span>
                                            </li>
                                        @else
                                            <li class="single-seat">
                                                <img src="{{ asset('client/images/movie/seat02-booked.png') }}" alt="seat">
                                                <span class="sit-num">{{ $chairs->name }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </li>
                            </ul>
                            <span>{{ $double->row }}</span>
                        </li>
                    </ul>
                </div>
            @endforeach
        </div>
        <div class="client_use container">
            <div class="client_item">
                <img src="{{ asset('client/images/movie/seat01-free.png') }}" alt="seat">
                <h5>:</h5>
                <h6>Ghế đơn còn trống</h6>
            </div>
            <div class="client_item">
                <img src="{{ asset('client/images/movie/seat02-free.png') }}" alt="seat">
                <h5>:</h5>
                <h6>Ghế đôi còn trống</h6>
            </div>
            <div class="client_item">
                <img src="{{ asset('client/images/movie/seat01.png') }}" alt="seat">
                <h5>:</h5>
                <h6>Ghế đơn đã được đạt</h6>
            </div>
            <div class="client_item">
                <img src="{{ asset('client/images/movie/seat02.png') }}" alt="seat">
                <h5>:</h5>
                <h6>Ghế đôi đã được đặt</h6>
            </div>
        </div>
        <div class="proceed-book bg_img" data-background="{{ asset('client/images/movie/movie-bg-proceed.jpg') }}">
            <div class="proceed-to-book">
                <div class="book-item">
                    <span>You have Choosed Seat</span>
                    <h3 class="title seat-site"></h3>
                </div>
                <div class="book-item">
                    <span>total price</span>
                    <h3 class="title price"></h3>
                </div>
                <div class="book-item">
                    <a href="{{ route('client.price.check-out') }}" class="custom-button">proceed</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ==========Movie-Section========== -->

@endsection

@section('js-custom')
    <script type="text/javascript">
        $(document).ready(function() {
            $('.single-seat').on('click', function(event) {
                event.preventDefault();

                var url = $(this).data('url');

                $.ajax({ //form
                    url: url, //action
                    method: 'GET', //method
                    success: function(response){
                        alert(response.message);
                        $('.seat-site').html(response.totalName);
                        $('.price').html('$' + response.totalPrice);
                    },
                    statusCode: {
                        401: function() {
                            window.location.href = "{{ route('login') }}";
                        }
                    }
                });

            })
        })
    </script>
@endsection

{{-- var id = $(this).data('id');

var url = $(this).data('url');

$.ajax({ //form
    url: url, //action
    method: 'GET', //method
    success: function(response){
        alert(response.message);
        $('.number-item-in-cart').html(response.numberItem);
        $('#item-'+ id).empty(); 
    },
    statusCode: {
        401: function() {
            window.location.href = "{{ route('login') }}";
        }
    }
}); --}}

