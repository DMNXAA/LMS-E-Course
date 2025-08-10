@extends('admin.admin') {{-- Layout utama kamu --}}

@section('title', 'Edit Profil Pengguna')

@section('content_header')
    <h1>Edit Profil Pengguna</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- ✅ Notifikasi sukses --}}
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success">
                    Profil berhasil diperbarui!
                </div>
            @endif

            {{-- ✅ Validasi error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ✅ Form update profil --}}
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH') {{-- ← Wajib agar route PATCH dikenali --}}

                <!-- Nama -->
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="name" name="name"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <!-- Password Baru -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>

                <!-- Show password toggle -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="show_password">
                    <label class="form-check-label" for="show_password">Show Password</label>
                </div>

                <!-- Tombol Simpan -->
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@stop

@push('scripts')
    <script>
        document.getElementById('show_password').addEventListener('change', function () {
            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');
            const type = this.checked ? 'text' : 'password';
            if (password) password.type = type;
            if (confirmation) confirmation.type = type;
        });
    </script>
@endpush
