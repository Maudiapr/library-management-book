<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-3" style="color: #2986cc;" id="editProfileLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editBookForm" action="#" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="d-flex flex-column gap-3">
                    <div class="d-flex flex-column w-100">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" value="Ucup" placeholder="Username">
                    </div>
                    
                    <div class="d-flex flex-column w-100">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" value="ucup@email.com" placeholder="Email">
                    </div>

                    <div class="d-flex flex-column w-100">
                        <label for="newPassword">New password</label>
                        <input type="password" class="form-control" name="newPassword" placeholder="*******">
                        </div>
                    
                    <div class="d-flex flex-column w-100">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" class="form-control" name="confirmPassword" placeholder="*******">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
