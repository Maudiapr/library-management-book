@extends('layout.main')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-column gap-3 w-100">

        <div class="d-flex gap-3">
            <div class="card flex-fill">
                <p class="fw-bold fs-4">Books</p>
                <h3>150</h3>
            </div>

            <div class="card flex-fill">
                <p class="fw-bold fs-4">Added</p>
                <h3>15</h3>
            </div>

            <div class="card flex-fill">
                <p class="fw-bold fs-4">Deleted</p>
                <h3>9</h3>
            </div>
        </div>

        <div class="d-flex gap-2">
            <input type="text" class="form-control" placeholder="Search Book">

            <button type="button" class="btn" style="background-color: #2986cc; color: white;">Search</button>
        </div>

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
                        <tr>
                            <td><a href="#" class="text-decoration-none fw-semibold" style="color: black;" data-bs-toggle="modal" data-bs-target="#bookDetailModal">Second Sisters</a></td>
                            <td>Chan Ho-Kei</td>
                            <td>Detective</td>
                            <td>1</td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editBookModal"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteBookModal"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @include('components.updateBookModal')
    @include('components.deleteBookModal')
    @include('components.informationBookModal')
@endsection
