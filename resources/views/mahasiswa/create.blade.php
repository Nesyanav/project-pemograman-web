@extends('layouts.app') @section('content') <div class="container-fluid">
    <h3 class="mb-4">Tambah Data Mahasiswa</h3>
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <form action="{{ route('mahasiswa.store') }}" method="POST"> @csrf <div class="mb-3">
                    <label class="form-label">NIM</label> <input type="text" name="nim" class="form-control" required>
                </div>
                <div class="mb-3"> <label class="form-label">Nama Mahasiswa</label> <input type="text" name="nama" class="form-control" required> </div>
                <div class="mb-3"> <label class="form-label">Jurusan</label> <input type="text" name="jurusan" class="form-control" required> </div>
                <div class="mb-3"> <label class="form-label">Angkatan</label> <input type="number" name="angkatan" class="form-control" required> </div>
                <button type="submit" class="btn btn-primary">Simpan Data</button> <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection