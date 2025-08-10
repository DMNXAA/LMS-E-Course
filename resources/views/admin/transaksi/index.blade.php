@extends('admin.admin')

@section('title', 'Data Transaksi')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Data Transaksi</h1>

    <table class="table table-bordered table-striped" id="transaksiTable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>User</th>
                <th>Jenis</th>
                <th>Kursus</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Metode</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $trx)
                <tr id="row-{{ $trx->id }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->user->name }}</td>
                    <td>{{ ucfirst($trx->jenis) }}</td>
                    <td>{{ $trx->kursus->judul ?? '-' }}</td>
                    <td>Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ 
                            $trx->status == 'berhasil' ? 'success' : 
                            ($trx->status == 'pending' ? 'warning' : 'danger') 
                        }}">
                            {{ ucfirst($trx->status) }}
                        </span>
                    </td>
                    <td>{{ $trx->metode_pembayaran }}</td>
                    <td>
                        <a href="{{ route('admin.transaksi.show', $trx->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button class="btn btn-danger btn-sm btn-hapus" 
                                data-id="{{ $trx->id }}" 
                                data-kode="{{ $trx->kode_transaksi }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).on('click', '.btn-hapus', function () {
    let id = $(this).data('id');
    let kode = $(this).data('kode');
    let row = $('#row-' + id);

    Swal.fire({
        title: `Hapus transaksi ${kode}?`,
        text: "Data ini tidak bisa dikembalikan.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/transaksi/${id}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function () {
                    row.fadeOut(500, function () {
                        $(this).remove();
                    });
                    Swal.fire('Berhasil!', 'Transaksi dihapus.', 'success');
                },
                error: function () {
                    Swal.fire('Gagal!', 'Gagal menghapus data.', 'error');
                }
            });
        }
    });
});
</script>
@endpush
