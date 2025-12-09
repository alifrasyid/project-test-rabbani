@extends('layout')

@section('title', 'Dashboard SIAR')

@section('content')

<div class="text-center mb-4">
  <h2 class="fw-bold">Sistem Informasi Asset Rabbani</h2>
  <p class="text-muted">Aplikasi sederhana untuk pengelolaan data aset dan pengguna aset.</p>
</div>

<div class="row justify-content-center">
  <div class="col-md-4 mb-3">
    <div class="card shadow-sm p-3">
      <h5 class="text-muted">Total Aset</h5>
      <h1 class="fw-bold">{{ $totalAset }}</h1>
    </div>
  </div>

  <div class="col-md-4 mb-3">
    <div class="card shadow-sm p-3">
      <h5 class="text-muted">Pengguna Aset</h5>
      <h1 class="fw-bold">{{ $totalPengguna }}</h1>
    </div>
  </div>
</div>

@endsection