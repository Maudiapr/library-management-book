@extends('layout.mainLayout')

@section('title', 'Add Book')

@section('content')
    <form id="addBookForm" action="#" method="POST" class="d-flex flex-column flex-grow-1 justify-content-between"  novalidate>
        @csrf
        <div class="row g-3 mb-4">
            <div class="col-12 d-flex flex-column">
                <label for="title" class="fw-bold">Title</label>
                <input type="text" class="form-control" name="title" placeholder="Title" required>

                <div class="invalid-feedback">
                    The book title must be filled in!
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="author" class="fw-bold">Author</label>
                <input type="text" class="form-control" name="author" placeholder="Author" required>
            
                <div class="invalid-feedback">
                    Author must be filled in!
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="publisher" class="fw-bold">Publisher</label>
                <input type="text" class="form-control" name="publisher" placeholder="Penerbit" required>

                <div class="invalid-feedback">
                    Publisher must be filled in!
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="publication" class="fw-bold">Year of publication</label>
                <input type="number" class="form-control" name="publication" placeholder="YYYY" step="1" max="2099" min="1000" required>
                
                <div class="invalid-feedback">
                    The year must be a number! (1000-2099)
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="isbn" class="fw-bold">ISBN</label>
                <input type="text" class="form-control" name="isbn" placeholder="00000000000000" inputmode="numeric" maxlength="13" pattern="[0-9]{13}" required>
                
                <div class="invalid-feedback">
                    ISBN must consist of 13 digits.
                </div>
            </div>

            <div class="form-field">
                <label for="category" class="form-label fw-bold">Category</label>
                <select class="form-control" id="category" required>
                    <option selected disabled>Choose one…</option>
                    <option value="1">Fiksi</option>
                    <option value="2">Non Fiksi</option>
                </select>

                <div class="invalid-feedback">
                    Choose a book category!
                </div>
            </div>

            <div class="col-md-6 form-field">
                <label for="desc" class="form-label fw-bold">Description</label>
                <textarea class="form-control" id="desc" rows="3" style="resize: none;"></textarea>
            </div>

            <div class="col-md-6 d-flex gap-1 flex-column">
                <label for="cover" class="fw-bold">Upload Cover</label>
                <input type="file" class="form-control" name="cover" required>

                <div class="invalid-feedback">
                    Upload the book cover!
                </div>
            </div>

            <div class="col-12 d-flex gap-1 flex-column">
                <label for="quantity" class="fw-bold">Qty</label>
                <input type="number" class="form-control" name="quantity" min="1" value="1">
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
            <button type="submit" class="btn btn-primary">
                Add
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('addBookForm');

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
</script>
@endpush