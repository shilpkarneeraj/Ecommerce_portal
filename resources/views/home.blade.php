@extends('layouts.main')

@push('title')
<title>Home Page</title>
@endpush
     
@section('content')
<div id="uniqueSlider" class="carousel slide carousel-fade custom-carousel" data-bs-ride="carousel">
  
  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#uniqueSlider" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#uniqueSlider" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#uniqueSlider" data-bs-slide-to="2"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('assets/images/slide11.jpg.jpg') }}" class="d-block w-100" alt="Slide 1">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('assets/images/slide12.jpg.jpg') }}" class="d-block w-100" alt="Slide 2">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('assets/images/slide13.jpg.jpg') }}" class="d-block w-100" alt="Slide 3">
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#uniqueSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#uniqueSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

{{-- product section --}}

<section class="py-5">
    <div class="container">
        
        <div class="d-flex">
  <div class="p-2 flex-grow-1"><h1 class="mb-4">Top Deals</h1></div>
  <div class="p-2"><a href="{{url('category/electronics/tv')}}" class="btn theme-green-btn text-light">View All</a></div>
</div>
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
        
        <div class="d-flex">
  <div class="p-2 flex-grow-1"><h1 class="mb-4">Best Of Electronics</h1></div>
  <div class="p-2"><a href="{{url('category/electronics/tv')}} class="btn theme-orange-btn text-light">View All</a></div>
</div>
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
        
        <div class="d-flex">
  <div class="p-2 flex-grow-1"><h1 class="mb-4">Resuntly Viewed</h1></div>
  <div class="p-2"><a href="{{url('category/electronics/tv')}} class="btn theme-green-btn text-light">View All</a></div>
</div>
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

{{-- Populer deal --}}

{{-- Resuntly Viewed --}}
<section class="py-5">
    <div class="container">
        
        <div class="d-flex">
  <div class="p-2 flex-grow-1"><h1 class="mb-4">Populer Deal</h1></div>
  <div class="p-2"><a href="{{url('category/electronics/tv')}} class="btn theme-green-btn text-light">View All</a></div>
</div>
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