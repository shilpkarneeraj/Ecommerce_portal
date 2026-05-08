@extends('vendor.layout.main')

@push('title')
    <title>Vendor Forget</title>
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
                      <div class="row mt-5 p-5">
                      <div class="col-lg-12 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Phone No.</label>
                        <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="+91">
                      </div>

                       <div class="col-lg-12 mb-3">
                       <label for="exampleInputEmail1" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="******">
                      </div>

                      <div class="col-lg-12 mb-3">
                       <label for="exampleInputEmail1" class="form-label">Conform Password</label>
                        <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="******">
                      </div>
                      </div>
                      <a href="#" type="btn" class="btn btn-primary text-light form-control form-control-lg">Chenge Password</a>
                      <div class="text-center p-1 my-5">Have an account? <a href="{{url('vendor/login')}}"  class="text-decoration-none">Login</a></div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection