@extends('admin.admin')

@section('title', 'Dashboard & Edit Profil')

@section('content')
{{-- 🔽 Tombol Toggle Sidebar --}}
<button id="sidebarToggle" class="btn btn-secondary btn-sm">
    <span id="toggleIcon">&lt;</span>
</button>

<div id="main-content" class="container mt-4">
    <h1 class="mb-3">Dashboard</h1>
    <p class="mb-4">You're logged in!</p>

    {{-- Card ringkasan global --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total User</div>
                <div class="card-body">
                    <h4 class="card-title">{{ $totalUsers ?? 0 }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Kursus</div>
                <div class="card-body">
                    <h4 class="card-title">{{ $totalKursus ?? 0 }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Total Transaksi</div>
                <div class="card-body">
                    <h4 class="card-title">{{ $totalTransaksi ?? 0 }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Total Pendapatan</div>
                <div class="card-body">
                    <h4 class="card-title">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Info user yang login --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Selamat datang, {{ $user->name ?? 'User' }}!</strong>
        </div>
        <div class="card-body">
            <p><strong>Email:</strong> {{ $user->email ?? '-' }}</p>
            <p><strong>Kursus yang diikuti:</strong> {{ $kursusDiikuti ?? 0 }}</p>
            <p><strong>Transaksi yang dilakukan:</strong> {{ $transaksiUser ?? 0 }}</p>
        </div>
    </div>

    {{-- Form edit profil --}}
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Edit Profil</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="name" name="name"
                           value="{{ old('name', $user->name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                           value="{{ old('email', $user->email ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <div class="form-check mt-2">
                        <input type="checkbox" class="form-check-input" id="show_password">
                        <label class="form-check-label" for="show_password">Tampilkan Password</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- ✅ Style Toggle Sidebar --}}
@push('styles')
<style>
    .sidebar {
        width: 230px;
        height: 100vh;
        transition: width 0.3s ease;
        overflow-x: hidden;
        z-index: 1040;
    }

    .sidebar.collapsed {
        width: 60px;
    }

    .sidebar .nav-link span {
        transition: opacity 0.3s ease;
    }

    .sidebar.collapsed .nav-link span {
        opacity: 0;
        pointer-events: none;
    }

    #sidebarToggle {
        position: fixed;
        top: 12px;
        left: 230px;
        z-index: 1050;
        transition: left 0.3s ease;
    }

    .sidebar.collapsed + #sidebarToggle {
        left: 70px !important;
    }

    #main-content {
        margin-left: 230px;
        transition: margin-left 0.3s ease;
    }

    .sidebar.collapsed ~ #main-content {
        margin-left: 70px !important;
    }
</style>
@endpush

{{-- ✅ Script Sidebar + Show Password --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const toggleIcon = document.getElementById('toggleIcon');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            toggleIcon.innerHTML = sidebar.classList.contains('collapsed') ? '&gt;' : '&lt;';
        });

        const checkbox = document.getElementById('show_password');
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');

        if (checkbox) {
            checkbox.addEventListener('change', function () {
                const type = this.checked ? 'text' : 'password';
                if (password) password.type = type;
                if (confirmation) confirmation.type = type;
            });
        }
    });
</script>
@endpush