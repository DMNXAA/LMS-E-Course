@extends('admin.admin')
@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid mt-4">
    <h2 class="mb-4">⚙️ Pengaturan</h2>

    @if(session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf @method('PUT')

        <!-- Umum -->
        <div class="card mb-3">
            <div class="card-header fw-bold">🔐 Umum</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Nama Platform</label>
                    <input type="text" name="app_name" class="form-control"
                           value="{{ $settings['app_name'] ?? 'E-Course LMS' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Situs</label>
                    <input type="text" name="site_name" class="form-control"
                           value="{{ $settings['site_name'] ?? '' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" class="form-control"
                           value="{{ $settings['tagline'] ?? '' }}">
                </div>
            </div>
        </div>

        <!-- Email -->
        <div class="card mb-3">
            <div class="card-header fw-bold">📧 Email</div>
            <div class="card-body">
                <label class="form-label">Alamat Email Sistem</label>
                <input type="email" name="system_email" class="form-control"
                       value="{{ $settings['system_email'] ?? 'admin@example.com' }}">
            </div>
        </div>

        <!-- Tema -->
        <div class="card mb-3">
            <div class="card-header fw-bold">🎨 Tema</div>
            <div class="card-body">
                <label class="form-label">Warna Utama</label>
                <input type="color" name="primary_color" class="form-control"
                       style="height: 40px"
                       value="{{ $settings['primary_color'] ?? '#007bff' }}">
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </form>
</div>
@endsection
