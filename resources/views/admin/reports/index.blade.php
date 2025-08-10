@extends('admin.admin')

@section('title', 'Laporan Kursus')

@section('content')
    <div class="container mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-dark mb-3">
            <i class="fas fa-arrow-left"></i>
        </a>

        <h1 class="fw-bold mb-3">Laporan Kursus</h1>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Kursus</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Total Peserta</th>
                        <th>Detail Peserta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kursus as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>
                                @if($item->status === 'Aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>{{ $item->users->count() }} peserta</td>
                            <td>
                                @if($item->users->count() > 0)
                                    <ul class="mb-0">
                                        @foreach($item->users as $user)
                                            <li>
                                                {{ $user->name }} 
                                                <small class="text-muted">
                                                    (Bergabung: 
                                                    {{ $user->pivot->joined_at 
                                                        ? \Carbon\Carbon::parse($user->pivot->joined_at)->format('d-m-Y') 
                                                        : '-' }})
                                                </small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">Belum ada peserta</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada kursus tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
