@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Jenis Alat</h1>

    <form action="{{ route('jenis.update', $jenis->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_jenis" class="form-label">Nama Jenis</label>
            <input type="text" name="nama_jenis" class="form-control" value="{{ $jenis->nama_jenis }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jenis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
