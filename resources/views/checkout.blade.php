@extends('layouts.main')

@push('title')
<title>Checkout</title>
@endpush

@section('content')
<div class="container-fluid p-5 bg-light">
    <h1 class="text-center"><i class="fa-solid fa-right-from-bracket"></i></i>Check-out</h1>
</div>

{{--  start Billing Information --}}

<section>
                <div class="container mt-5 bg-light">
                    <h3>Billings Details</h3>
                    <div class="row">
                        <div class="col-lg-12 mt-3">
                            <form>
                                <div class="row mb-5">
                                    <div class="col-lg-12 mb-3">
                                         <select class="form-select" aria-label="Default select example">
                                          <option selected>Select Your Country</option>
                                          <option value="1">India</option>
                                          <option value="2">Uk</option>
                                          <option value="3">USA</option>
                                          <option value="3">Nepal</option>
                                          <option value="3">Tokyo</option>
                                          <option value="3">Berlin</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 mb-3"> <input type="text" class="form-control form-control-lg" placeholder="First name"></div>
                                    <div class="col-lg-6 mb-3"> <input type="text" class="form-control form-control-lg" placeholder="Last name"></div>
                                    <div class="col-lg-6 mb-3"> <input type="Email" class="form-control form-control-lg" placeholder="Your Phone"></div>
                                    <div class="col-lg-6 mb-3"> <input type="Email" class="form-control form-control-lg" placeholder="Your Email"></div>
                                    <div class="col-lg-6 mb-3"> <input type="Email" class="form-control form-control-lg" placeholder="Pin Code"></div>
                                    <div class="col-lg-6 mb-3"> <input type="Email" class="form-control form-control-lg" placeholder="City"></div>
                                    <div class="col-lg-6 mb-3"> <input type="Email" class="form-control form-control-lg" placeholder="State"></div>
                                    <div class="col-lg-6 mb-3"> <input type="Email" class="form-control form-control-lg" placeholder="Land-Mark"></div>
                                    <div class="col-lg-12 mt-4 mb-5"> <textarea class="form-control form-control-lg" placeholder="Your Addresh" rows="3"></textarea></div>
                                  
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            {{-- product  --}}

            <section>
    <div class="container">
        <h3>Your Orders</h3>
        <div class="row my-5 bg-light">
            <div class="col-lg-12">
                <table class="table">
  <thead>
    <tr>
      <th scope="col"><h4>Product</h4></th>
      <th scope="col"><h4>Price</h4></th>
      <th scope="col"><h4>Qunatity</h4></th>
      <th scope="col"><h4>Total</h4></th>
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
      <td>02</td>
      <td>₹ 598.00/-</td>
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
      <td>01</td>
      <td>₹ 39,999.00/-</td>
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
      <td>02</td>
      <td>₹ 11,998.00/-</td>
    </tr>
    <tr>
        <th colspan="3"><h5>Total</h5></th>
        <th><h5>₹ 52,495/-</h5></th>
    </tr>
  </tbody>
</table>
            </div>
        </div>
    </div>
</section>

{{-- payment --}}

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="form-check">
                 <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                 <label class="form-check-label" for="checkDefault">
                  <h5>UPI</h5>
                 </label>
               </div>
               <div class="form-check">
                 <input class="form-check-input" type="checkbox" value="" id="checkChecked" checked>
                 <label class="form-check-label" for="checkChecked">
                   <h5>Credit/Devid Card</h5>
                 </label>
            </div>
            <div class="col-lg-5">
                <div class="form-check">
                 <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                 <label class="form-check-label" for="checkDefault">
                   <h5>Cash On Delivery</h5>
                 </label>
               </div>
            </div>
             <a class="btn theme-orange-btn text-light rounded-pill mb-3 my-3">Please Order<i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>



@endsection