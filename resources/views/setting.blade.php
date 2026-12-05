
@extends('layout.main')

@section('title', 'Setting')

@section('content')
    <div class="d-flex flex-column flex-grow-1 w-100">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex flex-column gap-4">
            <input
                type="text"
                class="form-control setting-input"
                value="{{ $user->username }}"
                readonly
            >

            <input
                type="email"
                class="form-control setting-input"
                value="{{ $user->email }}"
                readonly
            >

            <input
                type="text"
                class="form-control setting-input"
                value="*********"
                readonly
            >
        </div>

        <div class="d-flex justify-content-end mt-auto pt-4">
            <button
                type="button"
                class="btn btn-primary px-4"
                data-bs-toggle="modal"
                data-bs-target="#editProfileModal"
            >
                Edit
            </button>
        </div>
    </div>

    @include('components.updateSettingModal')

@endsection
