@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Jenis Alat</h1>

    <form action="{{ route('jenis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_jenis" class="form-label">Nama Jenis</label>
            <input type="text" name="nama_jenis" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
