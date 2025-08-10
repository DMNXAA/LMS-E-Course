@extends('admin.admin')

@section('title', 'Daftar Transaksi')

@section('content')
<div class="container mt-4">
    <h1 class="fw-bold mb-3">Daftar Transaksi</h1>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama User</th>
                    <th>Nama Kursus</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $trx)
                    <tr>
                        <td>{{ $trx->kode }}</td>
                        <td>{{ $trx->user->name ?? '-' }}</td>
                        <td>{{ $trx->kursus->judul ?? '-' }}</td>
                        <td>{{ ucfirst($trx->metode) }}</td>
                        <td>
                            <span class="badge bg-{{ $trx->status === 'success' ? 'success' : ($trx->status === 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($trx->status) }}
                            </span>
                        </td>
                        <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
