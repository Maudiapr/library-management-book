
@extends('layout.mainLayout')

@section('title', 'Setting')

@section('content')
    <div class="d-flex flex-column flex-grow-1 w-100">
        <div class="d-flex flex-column gap-4">
            <input type="text" class="form-control setting-input" value="Ucup" readonly>
            <input type="email" class="form-control setting-input" value="ucup@email.com" readonly>
            <input type="text" class="form-control setting-input" value="*********" readonly>
        </div>

        <div class="d-flex justify-content-end mt-auto pt-4">
            <button type="button" class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit</button>
        </div>
    </div>
    @include('components.updateSetting')

@endsection
