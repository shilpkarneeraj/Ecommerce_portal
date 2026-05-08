
@extends('user.layout.main')
@push('title')
<title>Settings</title>
    
@endpush

@section('content')
       <div id="layoutSidenav_content">
        <main>
            <div class="container my-5 mx-4">
              <div class="card p-5">
                  <div class="row">
                 <div class="col-sm-5 my-5 mx-2">
                <img src="{{ asset('assets/images/dog.png.jpg') }}" class="rounded-circle img-fluid" style="height: 200px; width:230px;">
                <div class="col-sm-3 my-5 mx-5">
                    <label for="image" class="form-label btn btn-primary">Choose Image</label>
                     <input type="file" class="form-control d-none" id="image">
                </div>
              </div>
                  <div class="col-sm-6 my-3">
                  <h4>Account Settings</h4>
              <div class="row">
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">First Name</label>
                     <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Neeraj">
                </div>
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">Last Name</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="shilpkar">
                </div>
              </div>
              <div class="row">
                <div class="col-sm-12">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="ns@12gmail.com">
                </div>
              </div>
              <div class="row">
                <div class="col-sm-12">
                    <label for="exampleInputEmail1" class="form-label">Phone Number</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="7081981586">
                </div>
              </div>
              <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save an Chenge</button>
              </div>
              </div>
              </div>
             </div>


             <div class="card p-5">
                  <div class="row">
                  <div class="col-sm-12 my-3">
                  <h4>Account Settings</h4>
              <div class="row">
                <div class="col-sm-12">
                    <label for="exampleInputEmail1" class="form-label">Country</label>             
                           <select class="form-select form-select-sm" aria-label="Small select example">
                             <option selected>Open this select your countory </option>
                             <option value="1">India</option>
                             <option value="2">Uk</option>
                             <option value="3">Usa</option>
                           </select>
                </div>
              </div>
              <div class="row">
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">First name</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Fname">
                </div>
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">Last name</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Lnmae">
                </div>
              </div>
              <div class="row">
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Email">
                </div>
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">Phone Number</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="7081981586">
                </div>
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">Pin Code</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Pin code">
                </div>
                <div class="col-sm-6">
                    <label for="exampleInputEmail1" class="form-label">Land Mark</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Land Mark">
                </div>
              </div>
              <div class="mt-3">
                <button type="submit" class="btn btn-primary">Save an Chenge</button>
              </div>
              </div>
              </div>
             </div>
             </div>
            </div>
        </main>
       </div>
               


@endsection                