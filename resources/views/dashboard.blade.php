@extends('layouts.app') @section('content') <div class="container-fluid">
    <h3 class="mb-4">Dashboard</h3>
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Pengguna</h5>
                    <h2>120</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Mahasiswa</h5>
                    <h2>350</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5>Total Dosen</h5>
                    <h2>45</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Total Laporan</h5>
                    <h2>25</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-body">
            <h5>Selamat Datang</h5>
            <p>Selamat datang {{ Auth::user()->name }} di Dashboard Admin Laravel 13.</p>
        </div>
    </div>
</div>
@endsection