@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Laporan</h3>
        <a href="{{ route('laporan.create') }}" class="btn btn-primary">+ Tambah Laporan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow border-0">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $index => $lap)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $lap->judul }}</td>
                            <td>{{ $lap->kategori }}</td>
                            <td>{{ \Carbon\Carbon::parse($lap->tanggal)->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $lap->status == 'Selesai' ? 'success' : ($lap->status == 'Proses' ? 'warning' : 'secondary') }}">
                                    {{ $lap->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('laporan.destroy', $lap->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection