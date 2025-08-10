{{-- resources/views/admin/logs/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Log Aktivitas Admin</h1>

    <div class="alert alert-info">
        Halaman log belum diimplementasikan. Silakan hubungi developer untuk menambahkan fitur log.
    </div>

    {{-- Jika nanti ada data log, tampilkan di tabel ini --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Aktivitas</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="3" class="text-center">Belum ada data log</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
