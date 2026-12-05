@extends('layout.auth')

@section('title', 'Login')
@section('mainText', 'Login')
@section('description', 'Welcome back, Admin! Please log in to continue.')
@section('content')
    <form id="loginAcc" class="d-flex flex-column gap-3" novalidate>
        @csrf
        
        <div class="d-flex flex-column">
            <label for="exampleFormControlInput" class="form-label mb-2">Email address</label>
            <input type="email" class="form-control" id="exampleFormControlInput" placeholder="name@example.com" required>
        
            <div class="invalid-feedback">
                Please enter a valid email address.
            </div>
        </div>

        <div class="form-field">
            <label for="password" class="form-label">Password</label>

            <div class="input-group"> 
                <input type="password" id="password" class="form-control" minlength="8" placeholder="Enter your password" required>

                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                    <i id="eyeIcon" class="bi bi-eye"></i>
                </button>
            </div>

            <div class="invalid-feedback">
                The password must be at least 8 characters long.
            </div>
        </div>

        <div class="d-flex flex-column gap-2 justify-content-center align-items-center w-100">
            <button type="submit" class="button-color w-100" style="color: white;">Create Account</button>
            <p style="font-size: 13px;">Have an account? <a href="{{ route('register') }}" class="fw-bolder link-fs"> Sign in here</a></p>
        </div>
        
    </form>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    const form = document.getElementById('loginAcc');

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
</script>
@endpush