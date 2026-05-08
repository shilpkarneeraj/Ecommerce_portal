@extends('layouts.main')

@push('title')
<title>Product-Detail</title>
@endpush

@section('content')
<div class="container-fluid p-5 bg-light">
    <h1 class="text-center"><i class="fa-solid fa-layer-group"></i>Product Detail</h1>
</div>

<section class="my-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 p-4">
                <img src="{{ asset('assets/images/tv.png') }}" class="rounded-img-fluid" style="height: 300px;">
            </div>
            <div class="col-lg-6 p-4">
                <div>
                    <h2>LED TV</h2>
                    <h5>₹ 24,099/-</h5>
                    <div>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star"></span>
                        <h6>2 Custmor Rettings</h6>
                    </div>
                           <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
                    <div>
                        <div class="d-flex flex-row mb-3">
                            <div class="p-1"><h6>Quantity:-</h6></div>
                            <div class="p-1">
                                <spam class="btn btn-secondary btn-sm  rounded-start-pill"><i class="fa-solid fa-minus"></i></spam>
                                <spam class="mx-2">01</spam>
                                <spam class="btn btn-secondary btn-sm  rounded-end-pill"><i class="fa-solid fa-plus"></i></spam>
                            </div>
                        </div>
                           <a class="btn theme-green-btn text-light rounded-pill me-1">Add To Card</a>
                           <a class="btn theme-orange-btn text-light rounded-pill">Buy Now</a>
                    </div>
                </div>
               
            </div>
            <div>
               <h4>Product Discription</h4>
               <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
               <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
            </div>
            {{-- Releted  --}}
            <div>
                <section class="py-5">  
    <div class="container">
        
        <div class="d-flex">
  <div class="p-2 flex-grow-1"><h1 class="mb-4">Releted Product</h1></div>
  <div class="p-2"><a href="#" class="btn theme-green-btn text-light">View All</a></div>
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

            </div><hr>
            {{-- Resuntly Review --}}
            <section>
                <div class="row mt-4">
                    <h2>02 Review</h2>
                    <div class="col-sm-2">
                        <img src="{{ asset('assets/images/neeraj.jpg') }}" class="rounded-circle img-fluid" style="height: 200px;">
                    </div>
                    <div class="col-sm-10">
                        <h4>Shilpkarneeeraj</h4>
                        <div>
                         <div class="d-flex">
                               <div class="p-2 flex-grow-1"><h6 class="mb-4">29july 2025</h6></div>
                               <div class="p-2"><div>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star"></span>
                        <h6>2 Custmor Rettings</h6>
                    </div></div>
                         </div>
                         <div>
                            <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                            <a class="btn theme-orange-btn text-light rounded-pill mt-4 ">Reply</a>
                         </div>
                       
                        </div>
                    </div>
                </div>
            </section>

            <section>
                <div class="row mt-4">
                    <div class="col-sm-2">
                        <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle img-fluid" style="height: 200px;">
                    </div>
                    <div class="col-sm-10">
                        <h4>Neeru Bhai </h4>
                        <div>
                         <div class="d-flex">
                               <div class="p-2 flex-grow-1"><h6 class="mb-4">29july 2025</h6></div>
                               <div class="p-2"><div>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star"></span>
                        <h6>2 Custmor Rettings</h6>
                    </div></div>
                         </div>
                         <div>
                            <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                            <a class="btn theme-orange-btn text-light rounded-pill mt-4 ">Reply</a>
                         </div>
                       
                        </div>
                    </div>
                </div>
            </section>

            {{-- Add A Review --}}
            <section>
                <div class="container mt-5 bg-light">
                    <h3>Add A Review</h3>
                    <h6>Rate this product? *</h6>
                    <div>
                         <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                               <span class="fa fa-star checked"></span>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 mt-3">
                            <form>
                                <div class="row mb-5">
                                    <div class="col-lg-6"> <input type="text" class="form-control form-control-lg" placeholder="User name"></div>
                                    <div class="col-lg-6"> <input type="Email" class="form-control form-control-lg" placeholder="Email"></div>
                                    <div class="col-lg-12 mt-4 mb-5"> <textarea class="form-control form-control-lg" placeholder="Massege" rows="3"></textarea></div>
                                 <a class="btn theme-orange-btn text-light rounded-pill">Post comment<i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection