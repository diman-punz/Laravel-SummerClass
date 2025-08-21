@extends('web.layouts.master')
@section('content')
<body>

    <!-- Service Content -->
    <div class="container mt-4">
        <h1 class="text-center mb-4">Our Services</h1>
        
        <div class="row">
            <!-- Service 1 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Web Design</h5>
                        <p class="card-text">Professional website design tailored to your business needs.</p>
                    </div>
                </div>
            </div>
            
            <!-- Service 2 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">SEO Optimization</h5>
                        <p class="card-text">Improve your search rankings and attract more customers.</p>
                    </div>
                </div>
            </div>
            
            <!-- Service 3 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Digital Marketing</h5>
                        <p class="card-text">Grow your business with targeted online advertising.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
@endsection