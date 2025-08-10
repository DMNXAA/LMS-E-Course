@extends('admin.admin')

@section('title', 'Kelola Kursus')

@push('styles')
<style>
    .table td, .table th {
        vertical-align: middle;
    }

    .btn i {
        margin-right: 4px;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4">
    {{-- ✅ Flash message sukses --}}
    @if(session('success'))
        <div id="alert-success" class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const alert = document.getElementById('alert-success');
                if (alert) {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Kelola Kursus</h2>
        <a href="{{ route('admin.kursus.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kursus
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle" id="tabel-kursus">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kursus as $i => $item)
                            <tr id="row-{{ $item->id }}">
                                <td class="no">{{ $i + 1 }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->kategori ?? '-' }}</td>
                                <td>{{ $item->durasi ?? '-' }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.kursus.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="#" onclick="hapusKursus({{ $item->id }}, '{{ $item->judul }}')" class="btn btn-danger btn-sm">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada kursus.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- ✅ DataTables --}}
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            $('#tabel-kursus').DataTable({
                responsive: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    zeroRecords: "Tidak ditemukan",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                }
            });

            updateNomorUrut(); // Pastikan nomor urut tetap teratur
        });

        function hapusKursus(id, judul) {
            Swal.fire({
                title: `Yakin ingin menghapus kursus "${judul}"?`,
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/admin/kursus/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const row = document.getElementById(`row-${id}`);
                            row.style.transition = 'all 0.5s ease-out';
                            row.style.transform = 'translateX(-100%)';
                            row.style.opacity = '0';
                            setTimeout(() => {
                                row.remove();
                                updateNomorUrut();
                                Swal.fire('Berhasil!', data.message, 'success');
                            }, 500);
                        } else {
                            Swal.fire('Gagal!', data.message, 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus.', 'error');
                    });
                }
            });
        }

        function updateNomorUrut() {
            document.querySelectorAll('td.no').forEach((el, index) => {
                el.textContent = index + 1;
            });
        }
    </script>
@endpush
