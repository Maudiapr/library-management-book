
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-3" style="color: #2986cc;" id="editProfileLabel">
                    Edit Profile
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form
                id="editProfileForm"
                action="{{ route('setting.update') }}"
                method="POST"
                novalidate
            >
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="d-flex flex-column gap-3">

                            <div class="d-flex flex-column w-100">
                                <label for="username">Username</label>

                                <input
                                    type="text"
                                    class="form-control @error('username', 'updateProfile') is-invalid @enderror"
                                    id="username"
                                    name="username"
                                    value="{{ old('username', $user->username) }}"
                                    placeholder="Username"
                                    minlength="6"
                                    maxlength="20"
                                    required
                                >

                                <div class="invalid-feedback">
                                    @error('username', 'updateProfile')
                                        {{ $message }}
                                    @else
                                        The username must be 6–20 characters long.
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-column w-100">
                                <label for="email">Email</label>

                                <input
                                    type="email"
                                    class="form-control @error('email', 'updateProfile') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Email"
                                    maxlength="255"
                                    required
                                >

                                <div class="invalid-feedback">
                                    @error('email', 'updateProfile')
                                        {{ $message }}
                                    @else
                                        Please enter a valid email address.
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-column w-100">
                                <label for="newPassword">New password</label>

                                <input
                                    type="password"
                                    class="form-control @error('password', 'updateProfile') is-invalid @enderror"
                                    id="newPassword"
                                    name="password"
                                    placeholder="*******"
                                    minlength="8"
                                    autocomplete="new-password"
                                >

                                <div class="invalid-feedback">
                                    @error('password', 'updateProfile')
                                        {{ $message }}
                                    @else
                                        The password must be at least 8 characters long.
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-column w-100">
                                <label for="confirmPassword">Confirm Password</label>

                                <input
                                    type="password"
                                    class="form-control @error('password_confirmation', 'updateProfile') is-invalid @enderror"
                                    id="confirmPassword"
                                    name="password_confirmation"
                                    placeholder="*******"
                                    autocomplete="new-password"
                                >

                                <div class="invalid-feedback">
                                    @error('password_confirmation', 'updateProfile')
                                        {{ $message }}
                                    @else
                                        Password confirmation does not match.
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const form = document.getElementById('editProfileForm');
        const password = document.getElementById('newPassword');
        const confirmation = document.getElementById('confirmPassword');

        function validatePassword() {
            const hasPassword =
                password.value !== '' || confirmation.value !== '';

            password.required = hasPassword;
            confirmation.required = hasPassword;

            confirmation.setCustomValidity('');

            if (password.value !== confirmation.value) {
                confirmation.setCustomValidity(
                    'Password confirmation does not match.'
                );
            }
        }

        password.addEventListener('input', validatePassword);
        confirmation.addEventListener('input', validatePassword);

        form.addEventListener('submit', function(event) {
            validatePassword();

            form.classList.add('was-validated');

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
        });

        // Reopen modal if server-side validation fails
        @if ($errors->updateProfile->any())
            window.addEventListener('load', function() {
                document.querySelector(
                    '[data-bs-target="#editProfileModal"]'
                )?.click();
            });
        @endif
    })();
</script>
@endpush
