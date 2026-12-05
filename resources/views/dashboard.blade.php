
@extends('layout.main')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-column gap-3 w-100">

        <div class="d-flex gap-3">
            <div class="card flex-fill">
                <p class="fw-bold fs-4">Books</p>
                <h3>{{ $totalBooks }}</h3>
            </div>

            <div class="card flex-fill">
                <p class="fw-bold fs-4">Added</p>
                <h3>{{ $addedBooks }}</h3>
            </div>

            <div class="card flex-fill">
                <p class="fw-bold fs-4">Deleted</p>
                <h3>{{ $deletedBooks }}</h3>
            </div>
        </div>

        <form
            action="{{ route('dashboard') }}"
            method="GET"
            class="d-flex gap-2"
        >
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search Book"
                value="{{ $search }}"
                maxlength="255"
            >

            <button
                type="submit"
                class="btn"
                style="background-color: #2986cc; color: white;"
            >
                Search
            </button>
        </form>

        <div class="book-list border-soft p-3">
            <h5>List of Books</h5>

            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td>
                                    <a
                                        href="#"
                                        class="text-decoration-none fw-semibold"
                                        style="color: black;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#bookDetailModal"
                                        data-book-id="{{ $book->id_book }}"
                                        data-url="{{ route('books.show', $book) }}"
                                    >
                                        {{ $book->title }}
                                    </a>
                                </td>

                                <td>
                                    {{ $book->authors->pluck('name')->implode(', ') ?: '-' }}
                                </td>

                                <td>
                                    {{ $book->category?->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $book->stock }}
                                </td>

                                <td>
                                    <div class="d-flex gap-2 justify-content-center">

                                        <button
                                            type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editBookModal"
                                            data-book-id="{{ $book->id_book }}"
                                            data-url="{{ route('books.show', $book) }}"
                                            data-update-url="{{ route('books.update', $book) }}"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteBookModal"
                                            data-book-id="{{ $book->id_book }}"
                                            data-delete-url="{{ route('books.destroy', $book) }}"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">
                                    No books found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    @include('components.updateBookModal')
    @include('components.deleteBookModal')
    @include('components.informationBookModal')
@endsection
