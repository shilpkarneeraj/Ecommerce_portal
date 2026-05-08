<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('title')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<link href="{{asset ('assets/css/style.css')}}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

  </head>
  <!--header section-->
  <body>
   
    <nav class="navbar navbar-expand-lg theme-navbar">
  <div class="container">
    <a class="navbar-brand" href="{{url('/')}}"><img src="{{ asset('assets/images/logoo.png') }}" style="width: 200px; height:100px;" class="card-img-top fixed-img" alt="..."></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div>   
         <form class="d-flex" role="search">
            <div class="input-group">
        <input class="form-control" style="width: 350px" type="search" placeholder="Search For Product" aria-label="Search"/>
        <button class="btn btn-light text-secondry" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>
    </div>
    <div>
          <a href="#" class="text-decoration-none text-light">Become a Seller</a>
      <a href="{{url('cart-list/product')}}" class="btn theme-green-btn text-light"><i class="fa-solid fa-cart-shopping"></i> Cart</a>
      <a href="{{url('login')}}" class="btn theme-orange-btn text-light"><i class="fa-solid fa-user"></i> Login</a>
    </div>
  </div>
</nav>
{{-- category --}}

<nav class="navbar navbar-expand-lg theme-navbar-light">
  <div class="container-fluid">
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link active text-dark" aria-current="page" href="{{'category/electronics'}}">Mobile</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active text-dark" aria-current="page" href="#">Fashion</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active text-dark" aria-current="page" href="#">Electronics</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active text-dark" aria-current="page" href="#">Furniture</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active text-dark" aria-current="page" href="#">Grocery</a>
        </li>
         <li class="nav-item">
          <a class="nav-link active text-dark" aria-current="page" href="{{'category/electronics/tv'}}">Applinces</a>
        </li>
        
      </ul>
    </div>
  </div>
</nav>