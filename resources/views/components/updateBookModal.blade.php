
<div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-3" style="color: #2986cc;" id="editBookLabel">Edit Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editBookForm" action="#" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <input type="hidden" name="edit_book_id" id="editBookId">

                <div class="modal-body">

                    <div id="editBookLoadError" class="alert alert-danger d-none"></div>

                    @if ($errors->updateBook->any())
                        <div class="alert alert-danger d-none" id="editBookValidationErrors">
                            <ul class="mb-0">
                                @foreach ($errors->updateBook->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">

                        <div class="col-12 d-flex flex-column">
                            <label for="editTitle" class="fw-bold">Title</label>
                            <input type="text" class="form-control" id="editTitle" name="title" maxlength="255" required>

                            <div class="invalid-feedback">
                                Please enter the book title.
                            </div>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editAuthor" class="fw-bold">Author</label>
                            <input type="text" class="form-control" id="editAuthor" name="author" maxlength="255" required>

                            <div class="invalid-feedback">
                                Please enter the author name.
                            </div>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editPublisher" class="fw-bold">Publisher</label>
                            <input type="text" class="form-control" id="editPublisher" name="publisher" placeholder="Publisher" maxlength="255" required>

                            <div class="invalid-feedback">
                                Please enter the publisher name.
                            </div>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editPublication" class="fw-bold">Year of publication</label>
                            <input type="number" class="form-control" id="editPublication" name="publication" placeholder="YYYY" min="1000" max="2099" step="1" required>

                            <div class="invalid-feedback">
                                Please enter a valid publication year (1000–2099).
                            </div>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editIsbn" class="fw-bold">ISBN</label>
                            <input type="text" class="form-control" id="editIsbn" name="isbn" placeholder="0000000000000" inputmode="numeric" minlength="13" maxlength="13" pattern="[0-9]{13}" required>

                            <div class="invalid-feedback">
                                ISBN must contain exactly 13 digits.
                            </div>
                        </div>

                        <div class="col-12 d-flex flex-column">
                            <label for="editCategory" class="fw-bold">Category</label>

                            <select class="form-select" id="editCategory" name="category" required>
                                <option value="" selected disabled>Choose one...</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id_category }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="invalid-feedback">
                                Please select a book category.
                            </div>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editDesc" class="fw-bold">Description</label>
                            <textarea class="form-control" id="editDesc" name="description" rows="3" maxlength="5000" style="resize: none;"></textarea>
                        </div>

                        <div class="col-md-6 d-flex flex-column">
                            <label for="editCover" class="fw-bold">Upload Cover</label>
                            <input type="file" class="form-control" id="editCover" name="cover" accept=".jpg,.jpeg,.png,.webp">

                            <div class="invalid-feedback">
                                Please upload a valid image file.
                            </div>
                        </div>

                        <div class="col-12 d-flex flex-column">
                            <label for="editQuantity" class="fw-bold">Qty</label>
                            <input type="number" class="form-control" id="editQuantity" name="quantity" min="1" max="2147483647" step="1" value="1" required>

                            <div class="invalid-feedback">
                                Quantity must be at least 1.
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="saveBookButton" disabled>Save</button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const modal = document.getElementById('editBookModal');
        const form = document.getElementById('editBookForm');
        const saveButton = document.getElementById('saveBookButton');
        const cover = document.getElementById('editCover');
        const loadError = document.getElementById('editBookLoadError');
        const validationErrors = document.getElementById('editBookValidationErrors');

        const oldBookId = {{ Illuminate\Support\Js::from(old('edit_book_id')) }};
        const oldData = {{ Illuminate\Support\Js::from(old()) }};

        let currentRequest = null;
        let restoreOldInput = Boolean(validationErrors && oldBookId);

        modal.addEventListener('show.bs.modal', async function(event) {
            const button = event.relatedTarget;

            if (!button) {
                return;
            }

            currentRequest?.abort();

            const request = new AbortController();
            currentRequest = request;

            form.reset();
            form.classList.remove('was-validated');
            cover.setCustomValidity('');

            loadError.classList.add('d-none');
            validationErrors?.classList.add('d-none');

            saveButton.disabled = true;

            const bookId = button.dataset.bookId;

            form.action = button.dataset.updateUrl;

            document.getElementById('editBookId').value = bookId;

            try {
                const response = await fetch(button.dataset.url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: request.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load book data.');
                }

                const book = await response.json();

                if (request.signal.aborted) {
                    return;
                }

                const useOldInput = restoreOldInput
                    && String(oldBookId) === String(bookId);

                const data = useOldInput ? oldData : book;

                document.getElementById('editTitle').value = data.title ?? '';
                document.getElementById('editAuthor').value = data.author ?? '';
                document.getElementById('editPublisher').value = data.publisher ?? '';
                document.getElementById('editPublication').value = data.publication ?? '';
                document.getElementById('editIsbn').value = data.isbn ?? '';
                document.getElementById('editCategory').value = data.category ?? '';
                document.getElementById('editDesc').value = data.description ?? '';
                document.getElementById('editQuantity').value = data.quantity ?? 1;

                if (useOldInput) {
                    validationErrors?.classList.remove('d-none');
                    restoreOldInput = false;
                }

                saveButton.disabled = false;

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                loadError.textContent = 'Unable to load book information. Please try again.';
                loadError.classList.remove('d-none');

                console.error(error);
            }
        });

        modal.addEventListener('hide.bs.modal', function() {
            currentRequest?.abort();
            saveButton.disabled = true;
        });

        function validateCover() {
            cover.setCustomValidity('');

            if (cover.files.length === 0) {
                return;
            }

            const file = cover.files[0];

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                cover.setCustomValidity('Please upload a valid image file.');
            } else if (file.size > 2 * 1024 * 1024) {
                cover.setCustomValidity('The cover must not exceed 2 MB.');
            }
        }

        cover.addEventListener('change', validateCover);

        form.addEventListener('submit', function(event) {
            validateCover();

            form.classList.add('was-validated');

            if (saveButton.disabled || !form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();

                return;
            }

            saveButton.disabled = true;
        });

        // Reopen edit modal when server-side validation fails
        function reopenModal() {
            if (!restoreOldInput) {
                return;
            }

            const buttons = document.querySelectorAll(
                '[data-bs-target="#editBookModal"]'
            );

            const button = Array.from(buttons).find(
                item => String(item.dataset.bookId) === String(oldBookId)
            );

            button?.click();
        }

        if (document.readyState === 'complete') {
            reopenModal();
        } else {
            window.addEventListener('load', reopenModal, {
                once: true
            });
        }
    })();
</script>
@endpush
