@extends('web.layouts.master')
@section('content')
<body>
   <!-- Hero Section -->
    <div class="bg-light p-5 mb-4">
        <div class="container">
            <h1 class="display-4">Welcome to Our Website</h1>
            <p class="lead">Discover amazing products and services tailored just for you.</p>
            <a class="btn btn-primary btn-lg" href="products.html" role="button">View Products</a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mb-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Quality Products</h5>
                        <p class="card-text">We offer only the highest quality products that meet your needs.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Excellent Service</h5>
                        <p class="card-text">Our customer service team is available 24/7 to assist you.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">Fast Delivery</h5>
                        <p class="card-text">Get your products delivered to your doorstep in no time.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
@endsection