@extends('web.layouts.master')
@section('content')
<body>


    <!-- About Content -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Our Story</h2>
                <p>Founded in 2010, our company has been dedicated to providing exceptional products and services to our customers. What started as a small family business has grown into a trusted name in the industry.</p>
                <p>We believe in quality, integrity, and customer satisfaction above all else. These values have guided us through our journey and will continue to shape our future.</p>
            </div>
            <div class="col-md-6">
                <h2>Our Mission</h2>
                <p>Our mission is to deliver innovative solutions that improve our customers' lives while maintaining the highest standards of quality and service.</p>
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="mb-0">Our Values</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Customer Focus</li>
                            <li class="list-group-item">Innovation</li>
                            <li class="list-group-item">Integrity</li>
                            <li class="list-group-item">Excellence</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="container mb-5">
        <h2 class="text-center mb-4">Meet Our Team</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Team Member">
                    <div class="card-body">
                        <h5 class="card-title">John Doe</h5>
                        <p class="card-text">CEO & Founder</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Team Member">
                    <div class="card-body">
                        <h5 class="card-title">Jane Smith</h5>
                        <p class="card-text">Marketing Director</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Team Member">
                    <div class="card-body">
                        <h5 class="card-title">Mike Johnson</h5>
                        <p class="card-text">Product Manager</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</html>
@endsection