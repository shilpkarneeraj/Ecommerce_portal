
@extends('user.layout.main')
@push('title')
<title>Order-history</title>
    
@endpush

@section('content')
       
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-flued px-4">
                        <div class="row my-3">
                            <h5>Order Detail: oct 03 2025. (2 product)</h5>
                           <div class="col-xl-5 col-md-5 mt-5 border border-primary mx-3 p-5 bg-warning">
                             <h4 class=" text-dark">Billing Addresh</h4>
                                    <spam>
                                    <p class="text-dark">Reference site about Lorem Ipsum, giving information on its origins, as well as a random Lipsum generator.</p>
                                </spam>
                                <spam class="text-dark "><strong>Email:</strong> neerajshilpkar4@gmail.com</spam><br>
                                <spam class="text-dark"><strong>Phone:</strong> 7081981586</spam>
                           </div>

                            <div class="col-xl-5 col-md-5 mt-5 border border-primary">
                                <h4 class=" text-dark">Order Summery</h4>
                                <spam class="text-dark "><strong>Order ID:</strong>001</spam><br>
                                <spam class="text-dark"><strong>Payment Method:</strong> COD</spam><br>
                                <spam class="text-dark"><strong>Subtotal:</strong>₹ 16,099/-</spam><br>
                                <spam class="text-dark"><strong>Discount:</strong>20%</spam><br>
                                <spam class="text-dark"><strong>Shipping Fees:</strong>Free</spam><hr>
                                <h4 class=" text-dark mt-5">Total:</h4><spam>₹ 15,847/-</spam>
                           </div>
                        </div>
                    </div>
                 <div class="container">
                       <div class="row">
                        <div class="col-lg-12">
                            <div class="position-relative m-4">
                         <div class="progress" role="progressbar" aria-label="Progress" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="height: 3px;">
                           <div class="progress-bar" style="width: 50%"></div>
                         </div>
                         <button type="button" class="position-absolute top-0 start-0 translate-middle btn btn-sm btn-primary rounded-pill" style="width: 2rem; height:2rem;">1</button>
                         <button type="button" class="position-absolute top-0 start-50 translate-middle btn btn-sm btn-primary rounded-pill" style="width: 2rem; height:2rem;">2</button>
                         <button type="button" class="position-absolute top-0 start-100 translate-middle btn btn-sm btn-secondary rounded-pill" style="width: 2rem; height:2rem;">3</button>
                      </div>
                        </div>
                    </div>
                 </div>

        <div class="row my-5 bg-light">
            <div class="col-lg-12 mt-5 p-5">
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
                              </tbody>
                  </table>
            </div>
        </div>
    </div>
                
                </main>
            </div>
               


@endsection                