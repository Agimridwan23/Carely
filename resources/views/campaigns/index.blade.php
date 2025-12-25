@extends('layouts.header')
@section('title', 'Daftar Campaign')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4">Daftar Campaign</h1>

    <div class="text-right mb-3">
        <a href="{{ route('campaigns.create') }}" class="btn btn-success">+ Tambah Campaign</a>
    </div>

    <div class="row">
        <div class="col-12">
            @if ($campaigns->isEmpty())
                <p class="text-center">Belum ada campaign.</p>
            @else
                <div class="container-xxl">
                    <table class="table table-striped table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Target</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($campaigns as $c)
                                <tr>
                                    <td class="text-center">
                                        @if ($c->thumbnail)
                                            <img src="{{ asset('images/campaigns/' . $c->thumbnail) }}" width="90">
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    <td>{{ $c->judul }}</td>

                                    <td>Rp {{ number_format($c->target_donasi, 0, ',', '.') }}</td>

                                    <td class="text-center">
                                        <form action="{{ route('campaigns.destroy', $c->id) }}" method="POST">
                                            <a href="{{ route('campaigns.edit', $c->id) }}" class="btn btn-sm btn-primary">EDIT</a>

                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#deleteModal{{ $c->id }}">HAPUS</button>

                                            {{-- Modal Hapus --}}
                                            <div class="modal fade" id="deleteModal{{ $c->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content">

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Konfirmasi Hapus Campaign</h5>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="modal-body">
                                                            Hapus campaign <b>{{ $c->judul }}</b> ?
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
