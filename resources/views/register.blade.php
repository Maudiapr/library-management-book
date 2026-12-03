@extends('layout.auth')

@section('title', 'Register')
@section('mainText', 'Register')
@section('description', 'Create an account to manage books and many more!')

@section('content')
    <div class="d-flex flex-column gap-3">
        <div class="form-field">
            <label for="fieldTextDesc" class="form-label">Username</label>
            <input type="text" class="form-control" id="fieldTextDesc">
            <small class="form-text">Must be 3-20 characters, letters and numbers only.</small>
        </div>

        <div class="d-flex flex-column">
            <label for="exampleFormControlInput" class="form-label mb-2">Email address</label>
            <input type="email" class="form-control" id="exampleFormControlInput" placeholder="name@example.com">
        </div>

        <div class="form-field">
            <label for="password" class="form-label">Password</label>

            <div class="input-group">
                <input type="password" id="password" class="form-control" minlength="8" maxlength="20" placeholder="Enter your password">

                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                    <i id="eyeIcon" class="bi bi-eye"></i>
                </button>
            </div>

            <div class="form-text">
                Password must be 8-20 characters long.
            </div>
        </div>

        <div class="form-field d-flex gap-5 align-items-center justify-content-between">
            <div class="form-field-content d-flex gap-2">
                <input type="checkbox" id="fieldOverheadCheck" class="check" required />
                <label for="fieldOverheadCheck">I agree to the terms</label>
            </div>
            <a href="#" class="link-fs text-end">Please read before agreeing.</a>
        </div>

        <div class="d-flex flex-column gap-2 justify-content-center align-items-center w-100">
            <button type="button" class="button-color w-100" style="color: white;">Create Account</button>
            <a href="" class="link-fs" style="font-size: 13px;">Already have an account?<span class="fw-bolder"> Log In</span></a>
        </div>
</div>
@endsection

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
</script>