
@extends('layout.auth')

@section('title', 'Login')
@section('mainText', 'Login')
@section('description', 'Welcome back, Admin! Please log in to continue.')

@section('content')
    <form
        id="loginAcc"
        action="{{ route('login.store') }}"
        method="POST"
        class="d-flex flex-column gap-3"
        novalidate
    >
        @csrf

        <div class="d-flex flex-column">
            <label for="exampleFormControlInput" class="form-label mb-2">Email address</label>

            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                id="exampleFormControlInput"
                placeholder="name@example.com"
                value="{{ old('email') }}"
                required
            >

            <div class="invalid-feedback">
                @error('email')
                    {{ $message }}
                @else
                    Please enter a valid email address.
                @enderror
            </div>
        </div>

        <div class="form-field">
            <label for="password" class="form-label">Password</label>

            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    minlength="8"
                    placeholder="Enter your password"
                    required
                >

                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                    <i id="eyeIcon" class="bi bi-eye"></i>
                </button>
            </div>

            <div class="invalid-feedback @error('password') d-block @enderror">
                @error('password')
                    {{ $message }}
                @else
                    The password must be at least 8 characters long.
                @enderror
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
