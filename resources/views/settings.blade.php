@extends('admin.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Pengaturan Sistem</h3>

    @if(session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="app_name" class="form-label">Nama Aplikasi</label>
            <input type="text" class="form-control" id="app_name" name="app_name" value="{{ $settings['app_name'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label for="system_email" class="form-label">Email Sistem</label>
            <input type="email" class="form-control" id="system_email" name="system_email" value="{{ $settings['system_email'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label for="primary_color" class="form-label">Warna Utama</label>
            <input type="color" class="form-control form-control-color" id="primary_color" name="primary_color" value="{{ $settings['primary_color'] ?? '#007bff' }}">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
    </form>
</div>
@endsection
