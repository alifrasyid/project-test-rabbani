@extends('layout')

@section('content')

<div class="card shadow-sm p-4">
  <h3 class="mb-4 fw-bold">Edit Aset</h3>

  <form method="POST" action="/assets/{{ $asset->id }}">
    @csrf @method('PUT')

    <div class="mb-3">
      <label class="form-label">Kode Aset</label>
      <input type="text" name="kode_aset" value="{{ $asset->kode_aset }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Aset</label>
      <input type="text" name="nama_aset" value="{{ $asset->nama_aset }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kategori</label>
      <input type="text" name="kategori" value="{{ $asset->kategori }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jumlah</label>
      <input type="number" name="jumlah" value="{{ $asset->jumlah }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Lokasi</label>
      <input type="text" name="lokasi" value="{{ $asset->lokasi }}" class="form-control" required>
    </div>

    <div class="text-end">
      <button class="btn btn-primary">Update</button>
    </div>
  </form>
</div>
@endsection