@extends('layout.auth')

@section('title', 'Register')
@section('mainText', 'Register')
@section('description', 'Create an account to manage books and many more!')

@section('content')
    <form id="registerAcc" class="d-flex flex-column gap-3" novalidate>
        <div class="form-field">
            <label for="fieldTextDesc" class="form-label">Username</label>
            <input type="text" class="form-control" id="fieldTextDesc" placeholder="Billie " minlength="6" maxlength="20" required>

            <div class="invalid-feedback">
                The username must be 6–20 characters long
            </div>
        </div>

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

        <div class="form-field">
            <input type="checkbox" id="fieldOverheadCheck" class="check" required>
            <label for="fieldOverheadCheck"><span style="font-size: 12px;">I agree to <a href="" class="link-fs">the Terms & Conditions and Privacy Policy</a></span></label>
        
            <div class="invalid-feedback">
                You must agree to the terms and conditions.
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