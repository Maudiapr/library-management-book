@extends('layout.authgit a')

@section('title', 'Login')
@section('mainText', 'Login')
@section('description', 'Welcome back, Admin! Please log in to continue.')
@section('content')
    <div class="d-flex flex-column gap-3">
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

        
        <div class="d-flex flex-column gap-2 justify-content-center align-items-center">
            <button type="button" class="button-color" style="color: white;">Create Account</button>
            <a href="" class="link-fs" style="font-size: 13px;">Don't have an account?<span class="fw-bolder"> Sign up</span></a>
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