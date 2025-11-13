@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Alat</h1>

    <div class="card">
        <div class="card-body">
            <h5>Nama Alat: {{ $alat->nama_alat }}</h5>
            <p>Stok: {{ $alat->stok }}</p>
            <p>Satuan: {{ $alat->satuan }}</p>
            <p>Jenis: {{ $alat->jenis->nama_jenis }}</p>
        </div>
    </div>

    <a href="{{ route('alat.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
