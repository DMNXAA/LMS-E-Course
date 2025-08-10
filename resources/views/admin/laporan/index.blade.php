@extends('layouts.admin')

@section('title', 'Laporan Kursus')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Laporan Kursus</h1>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul Kursus</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Total Peserta</th>
                <th>Aksi</th> {{-- ✅ Tambah kolom Aksi --}}
            </tr>
        </thead>
        <tbody>
            @foreach($kursus as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td>{{ $item->users_count }} peserta</td>
                    <td>
                        {{-- ✅ Form hapus --}}
                        <form action="{{ route('admin.kursus.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
