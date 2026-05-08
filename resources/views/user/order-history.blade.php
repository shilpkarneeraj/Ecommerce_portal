
@extends('user.layout.main')
@push('title')
<title>Order-history</title>
    
@endpush

@section('content')
       
            <div id="layoutSidenav_content">
                <main>
                     <div class="row my-5">
                        <div class="col-xl-12 col-md-12 p-5">
                           <div class="d-flex">
                            <h3>Order-history</h3>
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
                                       <td><a href="{{url('view-detail')}}" class="text-decoration-none">View Detail</a></td>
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
                                 
                                      <tr>
                                       <th scope="row">04</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>
                                 
                                      <tr>
                                       <th scope="row">05</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>

                                      <tr>
                                       <th scope="row">06</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>

                                      <tr>
                                       <th scope="row">07</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>

                                      <tr>
                                       <th scope="row">08</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>

                                      <tr>
                                       <th scope="row">09</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>

                                      <tr>
                                       <th scope="row">10</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>
                                 
                                      <tr>
                                       <th scope="row">11</th>
                                       <td>01/10/2025</td>
                                       <td>₹ 20,999</td>
                                       <td><span class="badge text-bg-primary">Delevered</span></td>
                                       <td><a href="{{url('details')}}" class="text-decoration-none">View Detail</a></td>
                                     </tr>
                                   </tbody>
                        </table>
                                 <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-center">
                                      <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Previous">
                                          <span aria-hidden="true">&laquo;</span>
                                        </a>
                                      </li>
                                      <li class="page-item"><a class="page-link" href="#">1</a></li>
                                      <li class="page-item"><a class="page-link" href="#">2</a></li>
                                      <li class="page-item"><a class="page-link" href="#">3</a></li>
                                      <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                          <span aria-hidden="true">&raquo;</span>
                                        </a>
                                      </li>
                                    </ul>
                                  </nav>
                           </div>
                        </div>
                     </div>
                </div>
                    </div>
                </main>
               


@endsection                