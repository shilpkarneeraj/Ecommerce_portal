
@extends('vendor.layout.main')
@push('title')
<title>Dashboard - Vendor</title>
    
@endpush

@section('content')
       
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="my-4">Dashboard</h1>
                        <div class="row">
                            <div class="col-xl-6 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body mx-auto"> <img src="{{asset('dashboard/assets/img/error-404-monochrome.svg')}}" style="width: 200px;"></div>
                                    <div>
                                       <h5 class="text-center">@Shilpkarneeraj</h5>
                                    </div>
                                </div>
                            </div>
                             <div class="col-xl-6 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <h4 class="text-center text-dark mt-3">Billing Addresh</h4>
                                    <spam>
                                    <p class="text-dark p-3">Reference site about Lorem Ipsum, giving information on its origins, as well as a random Lipsum generator.</p>
                                </spam>
                                <spam class="text-dark p-3"><strong>Email:</strong> neerajshilpkar4@gmail.com</spam>
                                <spam class="text-dark p-3"><strong>Phone:</strong> 7081981586</spam>
                                </div>
                                 </div>
                         </div>
                     </div>
                     <div class="row">
                        <div class="col-xl-12 col-md-12 p-5">
                           <div class="d-flex">
                            <h3>Resent Orders</h3>
                           <div class="ms-auto">
                             <a href="{{url('order-history')}}" class="mx-auto text-decoration-none btn btn-dark btn-sm">View All</a>
                           </div>
                           </div>
                           <div>
                            <table class="table">
  <thead>
    <tr>
      <th scope="col">Order Id</th>
      <th scope="col">Date</th>
      <th scope="col">Total</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">01</th>
      <td>01/10/2025</td>
      <td>₹ 20,999</td>
      <td><span class="badge text-bg-warning">Processing</span></td>
      <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
    </tr>
    <tr>
      <th scope="row">02</th>
      <td>01/10/2025</td>
      <td>₹ 20,999</td>
      <td><span class="badge text-bg-danger">On the Way</span></td>
      <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
    </tr>
    <tr>
      <th scope="row">03</th>
      <td>01/10/2025</td>
      <td>₹ 20,999</td>
      <td><span class="badge text-bg-primary">Delevered</span></td>
      <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
    </tr>
  </tbody>
</table>
                           </div>
                        </div>
                     </div>
                </div>
                    </div>
                </main>
               


@endsection                