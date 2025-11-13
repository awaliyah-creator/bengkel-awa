@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Jenis Alat</h1>
    <form method="GET" action="{{ route('jenis.index') }}" class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari jenis alat..." value="{{ request('search') }}">
    </form>
    <a href="{{ route('jenis.create') }}" class="btn btn-primary mb-3">+ Tambah Jenis</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Jenis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jenis as $j)
            <tr>
                <td>{{ $j->nama_jenis }}</td>
                <td>
                    <a href="{{ route('jenis.show', $j->id) }}" class="btn btn-info">Detail</a>
                    <a href="{{ route('jenis.edit', $j->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('jenis.destroy', $j->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Yakin hapus jenis ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2" class="text-muted">Belum ada data jenis alat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
