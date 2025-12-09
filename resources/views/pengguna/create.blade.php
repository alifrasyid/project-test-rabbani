@extends('layout')

@section('content')

<div class="card shadow-sm p-4">
  <h3 class="mb-4 fw-bold">Tambah Pengguna Aset</h3>

  <form method="POST" action="/pengguna">
    @csrf

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jabatan</label>
      <input type="text" name="jabatan" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Aset yang Dipakai</label>
      <select name="aset_id" class="form-control" required>
        <option value="">-- Pilih Aset --</option>
        @foreach($assets as $a)
        <option value="{{ $a->id }}">{{ $a->nama_aset }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Penggunaan</label>
      <input type="date" name="tanggal_penggunaan" class="form-control" required>
    </div>

    <div class="text-end">
      <button class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection