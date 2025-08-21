@extends('admin.layouts.master')

@section('title', 'Edit User')

@section('content')
<!-- Main Content -->
<div class="p-4">
    <h2>Edit User</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Needed for updating --}}

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name', $user->name) }}" required>
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   value="{{ old('email', $user->email) }}" required>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" 
                   name="age" 
                   id="age" 
                   class="form-control @error('age') is-invalid @enderror" 
                   value="{{ old('age', $user->age) }}" required>
            @error('age')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 position-relative">
            <label for="password" class="form-label"></label>
            <div class="input-group">
                <input type="password" 
                       name="password" 
                       id="password"
                       class="password form-control @error('password') is-invalid @enderror">
                <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                    <i class="bi password-toggle bi-eye"></i>
                </span>
            </div>
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Update
        </button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('body').on('click', '.password-toggle', function() {
            if ($(this).hasClass('bi-eye')) {
                $(this).removeClass('bi-eye');
                $(this).addClass('bi-eye-slash');
                $('.password').attr('type', 'text');
            } else {
                $(this).removeClass('bi-eye-slash');
                $(this).addClass('bi-eye');
                $('.password').attr('type', 'password');
            }
        });
    });
</script>
@endpush
