@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
<div class="container">
    <h1>Edit Profil</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" 
                   class="form-control @error('name') is-invalid @enderror" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $user->name) }}" 
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   id="email" 
                   name="email" 
                   value="{{ old('email', $user->email) }}" 
                   required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr>

        <div class="mb-3">
            <label for="password" class="form-label">Password Baru (kosongkan jika tidak ingin mengubah)</label>
            <input type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   autocomplete="new-password" 
                   placeholder="Minimal 8 karakter">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="form-check mt-2">
                <input type="checkbox" class="form-check-input" id="show_password">
                <label class="form-check-label" for="show_password">Show Password</label>
            </div>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" 
                   class="form-control" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   autocomplete="new-password" 
                   placeholder="Ulangi password baru">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('show_password');
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');

        checkbox.addEventListener('change', function () {
            const type = this.checked ? 'text' : 'password';
            password.type = confirmation.type = type;
        });
    });
</script>
@endpush
