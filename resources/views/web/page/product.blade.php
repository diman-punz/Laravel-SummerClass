@extends('web.layouts.master')
@section('content')
<body>
  
    <!-- Products Content -->
    <div class="container mt-4">
        <h1 class="text-center mb-4">Our Products</h1>
        
        <div class="row">
            <!-- Product 1 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 1">
                    <div class="card-body">
                        <h5 class="card-title">Premium Plan</h5>
                        <p class="card-text">Best for large businesses with advanced features.</p>
                        <span class="badge bg-success">$99.99</span>
                        <button class="btn btn-primary mt-2">Buy Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 2">
                    <div class="card-body">
                        <h5 class="card-title">Standard Plan</h5>
                        <p class="card-text">Perfect for small businesses and startups.</p>
                        <span class="badge bg-warning text-dark">$49.99</span>
                        <button class="btn btn-primary mt-2">Buy Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 3">
                    <div class="card-body">
                        <h5 class="card-title">Basic Plan</h5>
                        <p class="card-text">Great for personal use and small projects.</p>
                        <span class="badge bg-danger">$19.99</span>
                        <button class="btn btn-primary mt-2">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>
</html>
@endsection