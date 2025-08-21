@extends('admin.layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="row">
        <!-- Total Users -->
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Users</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $statistics['totalUsers'] }}</h5>
                    <p class="card-text">Number of registered users in the system.</p>
                </div>
            </div>
        </div>

        <!-- Total Admins -->
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Admins</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $statistics['totalAdmins'] }}</h5>
                    <p class="card-text">Number of admin accounts in the system.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
