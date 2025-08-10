@extends('layouts.admin')

@section('title', 'Edit Kursus')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-center">Edit Kursus</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.kursus.update', $kursus->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Judul Kursus --}}
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Kursus</label>
                    <input type="text" name="judul" id="judul"
                        class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul', $kursus->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" name="kategori" id="kategori"
                        class="form-control @error('kategori') is-invalid @enderror"
                        value="{{ old('kategori', $kursus->kategori) }}">
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Durasi --}}
                <div class="mb-3">
                    <label for="durasi" class="form-label">Durasi (jam)</label>
                    <input type="number" name="durasi" id="durasi"
                        class="form-control @error('durasi') is-invalid @enderror"
                        value="{{ old('durasi', $kursus->durasi) }}">
                    @error('durasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="text" name="harga" id="harga"
                        class="form-control @error('harga') is-invalid @enderror"
                        value="{{ old('harga', number_format($kursus->harga, 0, ',', '.')) }}"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '')" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status"
                        class="form-select @error('status') is-invalid @enderror" required>
                        <option value="aktif" {{ old('status', $kursus->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $kursus->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.kursus.index') }}" class="btn btn-secondary">
                        ← Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
