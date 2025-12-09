@extends('layout')

@section('content')

<div class="card shadow-sm p-4">
  <h3 class="mb-4 fw-bold">Edit Pengguna Aset</h3>

  <form method="POST" action="/pengguna/{{ $penggunas->id }}">
    @csrf @method('PUT')

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" value="{{ $penggunas->nama }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Jabatan</label>
      <input type="text" name="jabatan" value="{{ $penggunas->jabatan }}" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Aset yang Dipakai</label>
      <select name="aset_id" class="form-select" required>
        @foreach ($assets as $a)
        <option value="{{ $a->id }}" {{ $penggunas->aset_id == $a->id ? 'selected' : '' }}>
          {{ $a->nama_aset }}
        </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Penggunaan</label>
      <input type="date" name="tanggal_penggunaan" class="form-control" value="{{ $penggunas->tanggal_penggunaan }}"
        required>
    </div>

    <div class="text-end">
      <button class="btn btn-primary">Update</button>
    </div>
  </form>
</div>
@endsection