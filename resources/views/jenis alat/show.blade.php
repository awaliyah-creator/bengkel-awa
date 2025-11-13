@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Jenis Alat</h1>

    <div class="card">
        <div class="card-body">
            <h5>Nama Jenis: {{ $jenis->nama_jenis }}</h5>
            <p>Dibuat: {{ $jenis->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <a href="{{ route('jenis.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
