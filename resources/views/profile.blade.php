@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>

    <div class="d-flex align-items-center py-2 px-4 bg-light rounded-3 border">
        <div class="bi-person-circle me-3 fs-1"></div>
        <div>
            <h5 class="mb-2">My Profile</h5>
            <p class="mb-1">Nama: {{ $user->name }}</p>
            <p class="mb-0">Email: {{ $user->email }}</p>
        </div>
    </div>
</div>
@endsection