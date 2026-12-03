<div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-3" style="color: #2986cc;" id="editBookLabel">Edit Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editBookForm" action="#" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-12 d-flex flex-column">
                            <label for="editTitle" class="fw-bold">Title</label>
                            <input type="text" class="form-control" id="editTitle" name="title" value="Second Sisters" required>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editAuthor" class="fw-bold">Author</label>
                            <input type="text" class="form-control" id="editAuthor" name="author" value="Chan Ho-Kei" required>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editPublisher" class="fw-bold">Publisher</label>
                            <input type="text" class="form-control" id="editPublisher" name="publisher" placeholder="Publisher" required>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editPublication" class="fw-bold">Year of publication</label>
                            <input type="number" class="form-control" id="editPublication" name="publication" placeholder="YYYY" min="1000" max="2099" step="1" required>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editIsbn" class="fw-bold">ISBN</label>
                            <input type="text" class="form-control" id="editIsbn" name="isbn" placeholder="0000000000000" inputmode="numeric" minlength="13" maxlength="13" pattern="[0-9]{13}" required>
                        </div>

                        <div class="col-12 d-flex flex-column">
                            <label for="editCategory" class="fw-bold">Category</label>
                            <select class="form-select" id="editCategory" name="category" required>
                                <option value="" selected disabled>Choose one...</option>
                                <option value="1">Fiksi</option>
                                <option value="2">Non Fiksi</option>
                            </select>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editDesc" class="fw-bold">Description</label>
                            <textarea class="form-control" id="editDesc" name="description" rows="3" style="resize: none;"></textarea>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editCover" class="fw-bold">Upload Cover</label>
                            <input type="file" class="form-control" id="editCover" name="cover">
                        </div>

                        <div class="col-12 d-flex flex-column">
                            <label for="editQuantity" class="fw-bold">Qty</label>
                            <input type="number" class="form-control" id="editQuantity" name="quantity" min="1" value="1" required>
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
