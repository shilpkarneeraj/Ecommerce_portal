@extends('layouts.main')

@push('title')
<title>Category Page</title>
@endpush

@section('content')
<div class="container-fluid p-5 bg-light">
    <h1 class="text-center"><i class="fa-solid fa-layer-group"></i>Category</h1>
</div>

{{-- product section --}}

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/shoes.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Shoes</a></h5>
                        <p class="card-text">₹ 499/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/headphone2.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Headphones</a></h5>
                        <p class="card-text">₹ 1099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                   <a href="#"><img src="{{ asset('assets/images/furniture2.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Furniture</a></h5>
                        <p class="card-text">₹ 20,999</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/grocery.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Grocery</a></h5>
                        <p class="card-text">₹ 49/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/proteen.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Way Protein</a></h5>
                        <p class="card-text">₹ 1099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/iphone.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Mobiels</a></h5>
                        <p class="card-text">₹ 49,999/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Best of Electronic --}}

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/wifi.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Wi Fi</a></h5>
                        <p class="card-text">₹ 15,999/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                   <a href="#"><img src="{{ asset('assets/images/iron.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Iron</a></h5>
                        <p class="card-text">₹ 399/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/camra.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Camra</a></h5>
                        <p class="card-text">₹ 16,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/blutooth.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none"></a></h5>Blutooth
                        <p class="card-text">₹ 499/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/fan.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Fan</a></h5>
                        <p class="card-text">₹ 799/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- Resuntly Viewed --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/product1.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">T-Shirt</a></h5>
                        <p class="card-text">₹ 299/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/product2.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Baggy Jeans</a></h5>
                        <p class="card-text">₹ 1099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                   <a href="#"><img src="{{ asset('assets/images/product3.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Cooler</a></h5>
                        <p class="card-text">₹ 4,999</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/freez2.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Refezretor</a></h5>
                        <p class="card-text">₹ 31,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/product5.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Leptop</a></h5>
                        <p class="card-text">₹ 40,999/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/bottle.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Thermus</a></h5>
                        <p class="card-text">₹ 599/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- Resuntly Viewed --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/headphone2.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Headphone</a></h5>
                        <p class="card-text">₹ 1099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/iphone.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">iphone</a></h5>
                        <p class="card-text">₹ 49,999/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                   <a href="#"><img src="{{ asset('assets/images/camra.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Camra</a></h5>
                        <p class="card-text">₹ 16,099</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/furniture2.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Furniture</a></h5>
                        <p class="card-text">₹ 20,999/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/grocery.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Grocery</a></h5>
                        <p class="card-text">₹ 49/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/bottle.jpg') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Thermus</a></h5>
                        <p class="card-text">₹ 599/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection