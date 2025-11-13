@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Alat</h1>

    <form action="{{ route('alat.update', $alat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_alat" class="form-label">Nama Alat</label>
            <input type="text" name="nama_alat" class="form-control" value="{{ $alat->nama_alat }}" required>
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $alat->stok }}" required>
        </div>

        <div class="mb-3">
            <label for="satuan" class="form-label">Satuan</label>
            <input type="text" name="satuan" class="form-control" value="{{ $alat->satuan }}" required>
        </div>

        <div class="mb-3">
            <label for="jenis_id" class="form-label">Jenis Alat</label>
            <select name="jenis_id" class="form-select" required>
                @foreach($jenis as $j)
                    <option value="{{ $j->id }}" {{ $alat->jenis_id == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
