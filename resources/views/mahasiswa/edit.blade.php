@extends('layouts.app')

@section('title','Edit Mahasiswa Magang')

@section('content')
<h2>Edit Mahasiswa Magang</h2>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Prodi</label>
    <input type="text" name="prodi" value="{{ $mahasiswa->prodi }}" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Instansi Tujuan</label>
    <input type="text" name="instansi_tujuan" value="{{ $mahasiswa->instansi_tujuan }}" class="form-control">
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Tanggal Mulai</label>
      <input type="date" name="tanggal_mulai" value="{{ $mahasiswa->tanggal_mulai }}" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Tanggal Selesai</label>
      <input type="date" name="tanggal_selesai" value="{{ $mahasiswa->tanggal_selesai }}" class="form-control">
    </div>
  </div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
