@extends('layouts.main')

@push('title')
<title>Register1</title>
@endpush

@section('content')
<div class="container-fluid p-5 bg-light">
    <h1 class="text-center"><i class="fa-solid fa-users"></i></i>User Register</h1>
</div>
{{-- section start --}}
<section>
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-6">
                <a href="#"><img src="{{ asset('assets/images/dog.png.jpg') }}" style="width: 500px; height: 600px;"></a>
            </div>
            <div class="col-lg-6">
                <form>
                      <div class="mb-3">
                        {{-- <label for="exampleInputEmail1" class="form-label">Please Enter Your Mobail No.</label> --}}
                        <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="+917081981586">

                        <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Enter Your Otp</label>
                        <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="******">


                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                      </div>
                      <button type="submit" class="btn theme-orange-btn text-light form-control form-control-lg">Sign Up</button>
                      <div class="text-center p-5 my-5">Have an account? <a href="{{url('login')}}" class="text-decoration-none">Login</a></div>
                </form>
            </div>
        </div>
    </div>
</section>


@endsection