@extends('vendor.layout.main')

@push('title')
    <title>Vendor register</title>
@endpush
@section('content')
{{-- section start --}}
<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-6">
                <a href="#"><img src="{{ asset('assets/images/dog.png.jpg') }}" style="width: 500px; height: 600px;"></a>
            </div>
            <div class="col-lg-6">
                <form>
                      <div class="row">
                        <div class="col-lg-12 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Full Name</label>
                        <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Neeraj Shilpkar">
                      </div>

                      <div class="col-lg-6 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Phone No.</label>
                        <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="+91">
                      </div>

                      <div class="col-lg-6 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Email</label>
                        <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="ns@gmail.com">
                      </div>

                       <div class="col-lg-12 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Password</label>
                        <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="******">
                      </div>

                       <div class="col-lg-12 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Addresh</label>
                        <div class="form-floating">
                          <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
                          <label for="floatingTextarea2">Addresh</label>
                       </div>
                      </div>
                      </div>
                      <a href="{{url('vendor/login')}}" type="btn" class="btn btn-primary text-light form-control form-control-lg">Signup</a>
                      <div class="text-center p-5 my-5"> have an account? <a href="{{url('vendor/login')}}"  class="text-decoration-none">Login</a></div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection