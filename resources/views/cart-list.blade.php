@extends('layouts.main')

@push('title')
<title>Cart-list</title>
@endpush

@section('content')
<div class="container-fluid p-5 bg-light">
    <h1 class="text-center"><i class="fa-solid fa-cart-shopping"></i></i>Cart List</h1>
</div>
{{-- section start --}}

<section>
    <div class="container">
        <div class="row my-5">
            <div class="col-lg-12">
                <table class="table">
  <thead>
    <tr>
      <th scope="col"><h4>Product</h4></th>
      <th scope="col"><h4>Price</h4></th>
      <th scope="col"><h4>Qunatity</h4></th>
      <th scope="col"><h4>Subtotal</h4></th>
      <th scope="col"><h4>Remove</h4></th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th>
        <div class="d-flex">
            <div>
               <img src="{{ asset('assets/images/product1.jpg') }}" style="width: 100px;"></a>
            </div>
            <div>
                <h5 class="p-3">Tshirt</h5>
            </div>
        </div>
      </th>
      <td>₹ 299/-</td>
      <td><div>
                        <div class="d-flex flex-row mb-3">
                            <div class="p-1">
                                <spam class="btn btn-secondary btn-sm  rounded-start-pill"><i class="fa-solid fa-minus"></i></spam>
                                <spam class="mx-2">02</spam>
                                <spam class="btn btn-secondary btn-sm  rounded-end-pill"><i class="fa-solid fa-plus"></i></spam>
                            </div>
                        </div></td>
      <td>₹ 598.00/-</td>
      <td><button type="button" class="btn-close" aria-label="Close"></button></td>
    </tr>
  </tbody>
   <tbody>
    <tr>
      <th>
        <div class="d-flex">
            <div>
               <img src="{{ asset('assets/images/product5.jpg') }}" style="width: 100px;"></a>
            </div>
            <div>
                <h5 class="p-3">Leptop</h5>
            </div>
        </div>
      </th>
      <td>₹ 39,999/-</td>
      <td><div>
                        <div class="d-flex flex-row mb-3">
                            <div class="p-1">
                                <spam class="btn btn-secondary btn-sm  rounded-start-pill"><i class="fa-solid fa-minus"></i></spam>
                                <spam class="mx-2">01</spam>
                                <spam class="btn btn-secondary btn-sm  rounded-end-pill"><i class="fa-solid fa-plus"></i></spam>
                            </div>
                        </div></td>
      <td>₹ 39,999.00/-</td>
      <td><button type="button" class="btn-close" aria-label="Close"></button></td>
    </tr>
  </tbody>
   <tbody>
    <tr>
      <th>
        <div class="d-flex">
            <div>
               <img src="{{ asset('assets/images/product3.jpg') }}" style="width: 100px;"></a>
            </div>
            <div>
                <h5 class="p-3">Cooler</h5>
            </div>
        </div>
      </th>
      <td>₹ 5,999/-</td>
      <td><div>
                        <div class="d-flex flex-row mb-3">
                            <div class="p-1">
                                <spam class="btn btn-secondary btn-sm  rounded-start-pill"><i class="fa-solid fa-minus"></i></spam>
                                <spam class="mx-2">02</spam>
                                <spam class="btn btn-secondary btn-sm  rounded-end-pill"><i class="fa-solid fa-plus"></i></spam>
                            </div>
                        </div></td>
      <td>₹ 11,998.00/-</td>
      <td><button type="button" class="btn-close" aria-label="Close"></button></td>
    </tr>
  </tbody>
</table>
            </div>
            <div class="col-lg-5 ms-auto my-5">
                <div>
                    <h3>Price Detail</h3><hr>
                </div>
                <div class="d-flex">
                    <div>
                    <h5>Subtotal </h5>
                </div>
                <div class="ms-auto"><h5>	₹ 5,999/-</h5></div>
                </div>
                 <div class="d-flex">
                    <div>
                    <h5>Discount </h5>
                </div>
                <div class="ms-auto"><h5>	₹99/-</h5></div>
                </div>
                 <div class="d-flex">
                    <div>
                    <h5>Dilvery Charge </h5>
                </div>
                <div class="ms-auto"><h5>Free</h5></div>
                </div><hr>
                 <div class="d-flex">
                    <div>
                    <h5>Total </h5>
                </div>
                <div class="ms-auto"><h5>	₹ 5,900/-</h5></div>
                </div>
                <div class="mt-3"> <a href="{{url('checkout/product')}}" class="btn theme-orange-btn text-light rounded-pill w-100">Procead To Checkout <i class="fa-solid fa-arrow-right"></i></a></div>
            </div>
        </div>
    </div>
</section>

@endsection