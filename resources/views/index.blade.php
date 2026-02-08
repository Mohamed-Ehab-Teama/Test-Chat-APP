@extends('master')

@section('content')
    <!-- Chat -->
    <div class="welcome-content d-flex align-items-center justify-content-center">
        <div class="welcome-info text-center">
            <div class="welcome-box bg-white d-inline-flex align-items-center">
                <span class="avatar avatar-md me-2">
                    <img src="{{ asset('assets') }}/avatar-16.webp" alt="img" class="rounded-circle">
                </span>
                <h6>Welcome! Salom<img src="{{ asset('assets') }}/emoji-01.svg" alt="Image" class="ms-2"></h6>
            </div>
            <p>Choose a person or group to start chat with them.</p>
            <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new-chat"><i
                    class="ti ti-location me-2"></i>Invite Contacts</a>
        </div>
    </div>
    <!-- /Chat -->
@endsection
