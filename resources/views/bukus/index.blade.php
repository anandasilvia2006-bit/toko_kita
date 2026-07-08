@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <h2>Daftar Buku</h2>


    @can('isPustakawan')
        <a href="/bukus/create" class="btn btn-success mb-3">
            Tambah Buku
        </a>
    @endcan

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Tahun</th>
                <th>Sinopsis</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($bukus as $buku)
            <tr>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->pengarang }}</td>
                <td>{{ $buku->tahun_terbit }}</td>
                <td>{{ $buku->sinopsis }}</td>

                <td>
                    @can('isPustakawan')
                        <div class="d-flex gap-2">
                            <a href="/bukus/{{ $buku->id }}/edit"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="/bukus/{{ $buku->id }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @else
                        <span class="text-muted">
                            Hanya pustakawan yang dapat mengelola data
                        </span>
                    @endcan
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection