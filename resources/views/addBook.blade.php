
@extends('layout.main')

@section('title', 'Add Book')

@section('content')
    <form
        id="addBookForm"
        action="{{ route('books.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="d-flex flex-column flex-grow-1 justify-content-between"
        novalidate
    >
        @csrf

        <div class="row g-3 mb-4">
            <div class="col-12 d-flex flex-column">
                <label for="title" class="fw-bold">Title</label>

                <input
                    type="text"
                    class="form-control @error('title') is-invalid @enderror"
                    id="title"
                    name="title"
                    placeholder="Title"
                    value="{{ old('title') }}"
                    maxlength="255"
                    required
                >

                <div class="invalid-feedback">
                    @error('title')
                        {{ $message }}
                    @else
                        The book title must be filled in!
                    @enderror
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="author" class="fw-bold">Author</label>

                <input
                    type="text"
                    class="form-control @error('author') is-invalid @enderror"
                    id="author"
                    name="author"
                    placeholder="Author"
                    value="{{ old('author') }}"
                    maxlength="255"
                    required
                >

                <div class="invalid-feedback">
                    @error('author')
                        {{ $message }}
                    @else
                        Author must be filled in!
                    @enderror
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="publisher" class="fw-bold">Publisher</label>

                <input
                    type="text"
                    class="form-control @error('publisher') is-invalid @enderror"
                    id="publisher"
                    name="publisher"
                    placeholder="Penerbit"
                    value="{{ old('publisher') }}"
                    maxlength="255"
                    required
                >

                <div class="invalid-feedback">
                    @error('publisher')
                        {{ $message }}
                    @else
                        Publisher must be filled in!
                    @enderror
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="publication" class="fw-bold">Year of publication</label>

                <input
                    type="number"
                    class="form-control @error('publication') is-invalid @enderror"
                    id="publication"
                    name="publication"
                    placeholder="YYYY"
                    value="{{ old('publication') }}"
                    step="1"
                    max="2099"
                    min="1000"
                    required
                >

                <div class="invalid-feedback">
                    @error('publication')
                        {{ $message }}
                    @else
                        The year must be a number! (1000-2099)
                    @enderror
                </div>
            </div>

            <div class="col-md-6 d-flex flex-column">
                <label for="isbn" class="fw-bold">ISBN</label>

                <input
                    type="text"
                    class="form-control @error('isbn') is-invalid @enderror"
                    id="isbn"
                    name="isbn"
                    placeholder="00000000000000"
                    value="{{ old('isbn') }}"
                    inputmode="numeric"
                    maxlength="13"
                    pattern="[0-9]{13}"
                    required
                >

                <div class="invalid-feedback">
                    @error('isbn')
                        {{ $message }}
                    @else
                        ISBN must consist of 13 digits.
                    @enderror
                </div>
            </div>

            <div class="form-field">
                <label for="category" class="form-label fw-bold">Category</label>

                <select
                    class="form-control @error('category') is-invalid @enderror"
                    id="category"
                    name="category"
                    required
                >
                    <option value="" disabled @selected(!old('category'))>
                        Choose one…
                    </option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id_category }}"
                            @selected(old('category') == $category->id_category)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <div class="invalid-feedback">
                    @error('category')
                        {{ $message }}
                    @else
                        Choose a book category!
                    @enderror
                </div>
            </div>

            <div class="col-md-6 form-field">
                <label for="desc" class="form-label fw-bold">Description</label>

                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    id="desc"
                    name="description"
                    rows="3"
                    maxlength="5000"
                    style="resize: none;"
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6 d-flex gap-1 flex-column">
                <label for="cover" class="fw-bold">Upload Cover</label>

                <input
                    type="file"
                    class="form-control @error('cover') is-invalid @enderror"
                    id="cover"
                    name="cover"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <div class="invalid-feedback">
                    @error('cover')
                        {{ $message }}
                    @else
                        Upload the book cover!
                    @enderror
                </div>
            </div>

            <div class="col-12 d-flex gap-1 flex-column">
                <label for="quantity" class="fw-bold">Qty</label>

                <input
                    type="number"
                    class="form-control @error('quantity') is-invalid @enderror"
                    id="quantity"
                    name="quantity"
                    min="1"
                    step="1"
                    max="2147483647"
                    value="{{ old('quantity', 1) }}"
                    required
                >

                @error('quantity')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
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
