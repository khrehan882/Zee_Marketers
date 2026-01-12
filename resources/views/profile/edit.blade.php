@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Profile</h1>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <!-- Name -->
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control">
        </div>

        <!-- Email -->
        <div class="form-group mt-3">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control">
        </div>

        <hr class="my-4">

        <h5>Change Password</h5>

        <!-- Current Password -->
        <div class="form-group mt-3">
    <label for="current_password">Current Password</label>
    <input id="current_password" type="password" name="current_password" class="form-control" placeholder="Enter current password">
    @error('current_password')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


        <!-- New Password -->
        <div class="form-group mt-3">
    <label for="password">New Password</label>
    <input id="password" type="password" name="password" class="form-control" placeholder="Enter new password">
    @error('password')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


        <!-- Confirm New Password -->
        <div class="form-group mt-3">
            <label for="password_confirmation">Confirm New Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
        </div>

        <button type="submit" class="btn btn-primary mt-4">Update Profile</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        </script>
    @endif
@endsection
