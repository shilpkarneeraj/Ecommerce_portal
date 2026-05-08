@extends('layouts.main')

@push('title')
<title>Category Page</title>
@endpush

@section('content')
<div class="container-fluid p-5 bg-light">
    <h1 class="text-center"><i class="fa-solid fa-layer-group"></i>Subcategory</h1>
</div>



{{-- Best of Electronic --}}

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="{{url('category/electronics/tv/detail')}}"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="{{url('category/electronics/tv/detail')}}" class="text-dark text-decoration-none">Airtel LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Mi LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Sony LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none"> Olida LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Sumsang LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none"> Realmi LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
            <section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Airtel LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Mi LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Sony LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none"> Olida LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none">Sumsang LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
             <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card custom-card h-100 shadow-sm">
                    <a href="#"><img src="{{ asset('assets/images/tv.png') }}" class="card-img-top fixed-img" alt="..."></a>
                    <div class="card-body text-center">
                        <h5 class="card-title"><a href="#" class="text-dark text-decoration-none"> Realmi LED TV</a></h5>
                        <p class="card-text">₹ 24,099/-</p>
                        <a href="#" class="btn btn-primary custom-btn">Buy Now</a>
                    </div>
                </div>
            </div>
       </div>
</div>
</section>

@endsection