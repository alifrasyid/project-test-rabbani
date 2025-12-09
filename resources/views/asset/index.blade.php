@extends('layout')

@section('content')
<h3 class="text-purple">Data Aset</h3>
<a href="/assets/create" class="btn btn-primary mb-3">+ Tambah Aset</a>

<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Nama Aset</th>
        <th>Kategori</th>
        <th>Jumlah</th>
        <th>Lokasi</th>
        <th>Aksi</th>
      </tr>
    </thead>

    @foreach($assets as $a)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $a->kode_aset }}</td>
      <td>{{ $a->nama_aset }}</td>
      <td>{{ $a->kategori }}</td>
      <td>{{ $a->jumlah }}</td>
      <td>{{ $a->lokasi }}</td>
      <td>
        <a href="/assets/{{ $a->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
        <form action="/assets/{{ $a->id }}" method="POST" class="d-inline">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </table>
</div>
@endsection