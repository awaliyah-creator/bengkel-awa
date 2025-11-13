@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Transaksi</h1>

    <div class="card mb-3">
        <div class="card-body">
            <h5>Kode Transaksi: {{ $transaksi->kode_transaksi }}</h5>
            <p>Tanggal: {{ $transaksi->tanggal }}</p>
            <p>Admin: {{ $transaksi->user->name }}</p>
            <p>Keterangan: {{ $transaksi->keterangan }}</p>
        </div>
    </div>

    <h4>Daftar Alat yang Digunakan</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Alat</th>
                <th>Jumlah</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->detail as $d)
            <tr>
                <td>{{ $d->alat->nama_alat }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ $d->alat->satuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
