
@extends('layout.auth')

@section('title', 'Register')
@section('mainText', 'Register')
@section('description', 'Create an account to manage books and many more!')

@section('content')
    <form
        id="registerAcc"
        action="{{ route('register.store') }}"
        method="POST"
        class="d-flex flex-column gap-3"
        novalidate
    >
        @csrf

        <div class="form-field">
            <label for="fieldTextDesc" class="form-label">Username</label>

            <input
                type="text"
                name="username"
                class="form-control @error('username') is-invalid @enderror"
                id="fieldTextDesc"
                placeholder="Billie "
                value="{{ old('username') }}"
                minlength="6"
                maxlength="20"
                required
            >

            <div class="invalid-feedback">
                @error('username')
                    {{ $message }}
                @else
                    The username must be 6–20 characters long
                @enderror
            </div>
        </div>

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

        <div class="form-field">
            <input
                type="checkbox"
                name="terms"
                value="1"
                id="fieldOverheadCheck"
                class="check @error('terms') is-invalid @enderror"
                @checked(old('terms'))
                required
            >

            <label for="fieldOverheadCheck">
                <span style="font-size: 12px;">
                    I agree to <a href="" class="link-fs">the Terms & Conditions and Privacy Policy</a>
                </span>
            </label>

            <div class="invalid-feedback @error('terms') d-block @enderror">
                @error('terms')
                    {{ $message }}
                @else
                    You must agree to the terms and conditions.
                @enderror
            </div>
        </div>

        <div class="d-flex flex-column gap-2 justify-content-center align-items-center w-100">
            <button type="submit" class="button-color w-100" style="color: white;">Create Account</button>

            <p style="font-size: 13px;">Already have an account?<a href="{{ route('login') }}" class="fw-bolder link-fs"> Log In</a></p>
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

    const form = document.getElementById('registerAcc');

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
</script>
@endpush
