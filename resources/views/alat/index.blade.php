@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Alat & Bahan</h1>

    <a href="{{ route('alat.create') }}" class="btn btn-primary mb-3">+ Tambah Alat</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Alat</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Jenis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alat as $a)
            <tr>
                <td>{{ $a->nama_alat }}</td>
                <td>{{ $a->stok }}</td>
                <td>{{ $a->satuan }}</td>
                <td>{{ $a->jenis->nama_jenis }}</td>
                <td>
                    <a href="{{ route('alat.edit',$a->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('alat.destroy',$a->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
