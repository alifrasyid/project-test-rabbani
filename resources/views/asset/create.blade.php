@extends('layout')

@section('content')

<div class="card shadow-sm p-4">
  <h3 class="mb-4 fw-bold">Tambah Aset</h3>

  <form method="POST" action="/assets">
    @csrf

    <div class="mb-3">
      <label class="form-label">Kode Aset</label>
      <input type="text" name="kode_aset" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Aset</label>
      <input type="text" name="nama_aset" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kategori</label>
      <input type="text" name="kategori" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Lokasi</label>
      <input type="text" name="lokasi" class="form-control" required>
    </div>

    <div class="text-end">
      <button class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>

@endsection