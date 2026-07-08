@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="row mt-4">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Buku: {{ $buku->judul }}</h4>
            </div>

            <div class="card-body">
                <form action="/bukus/{{ $buku->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text"
                               name="judul"
                               value="{{ old('judul', $buku->judul) }}"
                               class="form-control @error('judul') is-invalid @enderror">

                        @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pengarang</label>
                        <input type="text"
                               name="pengarang"
                               value="{{ old('pengarang', $buku->pengarang) }}"
                               class="form-control @error('pengarang') is-invalid @enderror">

                        @error('pengarang')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number"
                               name="tahun_terbit"
                               value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                               class="form-control @error('tahun_terbit') is-invalid @enderror">

                        @error('tahun_terbit')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sinopsis</label>
                        <textarea name="sinopsis"
                                  rows="3"
                                  class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis', $buku->sinopsis) }}</textarea>

                        @error('sinopsis')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning text-dark fw-bold">
                        Update
                    </button>

                    <a href="/bukus" class="btn btn-secondary">
                        Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection