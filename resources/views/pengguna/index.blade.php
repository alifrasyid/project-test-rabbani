@extends('layout')

@section('content')
<h3 class="text-purple">Data Pengguna Aset</h3>

<a href="/pengguna/create" class="btn btn-primary mb-3">+ Tambah Pengguna</a>

<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jabatan</th>
        <th>Aset</th>
        <th>Tanggal Penggunaan</th>
        <th>Aksi</th>
      </tr>
    </thead>

    @foreach ($penggunas as $p)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $p->nama }}</td>
      <td>{{ $p->jabatan }}</td>
      <td>{{ $p->aset->nama_aset }}</td>
      <td>{{ $p->tanggal_penggunaan }}</td>
      <td>
        <a href="/pengguna/{{ $p->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

        <form action="/pengguna/{{ $p->id }}" class="d-inline" method="POST">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach

  </table>
</div>
@endsection