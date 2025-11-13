@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Transaksi Penggunaan Alat</h1>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="kode_transaksi" class="form-label">Kode Transaksi</label>
            <input type="text" name="kode_transaksi" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <hr>
        <h4>Detail Alat</h4>

        <div id="alat-wrapper">
            <div class="row mb-2">
                <div class="col-md-6">
                    <select name="alat_id[]" class="form-select" required>
                        <option value="">-- Pilih Alat --</option>
                        @foreach($alat as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_alat }} (Stok: {{ $a->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-row">Hapus</button>
                </div>
            </div>
        </div>

        <button type="button" id="add-row" class="btn btn-secondary mb-3">+ Tambah Alat</button>

        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function(){
        $("#add-row").click(function(){
            let row = `
            <div class="row mb-2">
                <div class="col-md-6">
                    <select name="alat_id[]" class="form-select" required>
                        <option value="">-- Pilih Alat --</option>
                        @foreach($alat as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_alat }} (Stok: {{ $a->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-row">Hapus</button>
                </div>
            </div>`;
            $("#alat-wrapper").append(row);
        });

        $(document).on("click", ".remove-row", function(){
            $(this).closest(".row").remove();
        });
    });
</script>
@endsection
