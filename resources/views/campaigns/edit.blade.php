@extends('layouts.header')
@section('title', 'Edit Campaign')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Edit Campaign</h2>

    <form action="{{ route('campaigns.update', $campaign->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Campaign</label>
            <input type="text" name="judul" class="form-control" value="{{ $campaign->judul }}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5">{{ $campaign->deskripsi }}</textarea>
        </div>

        <div class="form-group">
            <label>Target Donasi</label>
            <input type="number" name="target_donasi" class="form-control" value="{{ $campaign->target_donasi }}" required>
        </div>

        <div class="form-group">
            <label>Thumbnail</label><br>

            @if ($campaign->thumbnail)
                <img src="{{ asset('images/campaigns/' . $campaign->thumbnail) }}" width="120" class="mb-2">
            @endif

            <input type="file" name="thumbnail" class="form-control-file mt-2">
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
