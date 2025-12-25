@extends('layouts.header')
@section('title', 'Tambah Campaign')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Tambah Campaign</h2>

    <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Judul Campaign</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5"></textarea>
        </div>

        <div class="form-group">
            <label>Target Donasi (Rp)</label>
            <input type="number" name="target_donasi" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Thumbnail (Opsional)</label>
            <input type="file" name="thumbnail" class="form-control-file">
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
