@extends('layouts.app')

@section('title','Data Mahasiswa Magang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Data Mahasiswa Magang</h2>
  <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">Tambah</a>
</div>

<table class="table table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>NIM</th>
      <th>Prodi</th>
      <th>Instansi</th>
      <th>Periode</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($mahasiswa as $m)
    <tr>
      <td>{{ $loop->iteration + ($mahasiswa->currentPage()-1)*$mahasiswa->perPage() }}</td>
      <td>{{ $m->nama }}</td>
      <td>{{ $m->nim }}</td>
      <td>{{ $m->prodi }}</td>
      <td>{{ $m->instansi_tujuan }}</td>
      <td>{{ $m->tanggal_mulai }} - {{ $m->tanggal_selesai }}</td>
      <td>
        <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-sm btn-primary">Edit</a>
        <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $mahasiswa->links() }}
@endsection
