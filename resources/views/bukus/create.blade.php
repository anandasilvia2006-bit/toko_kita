<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Tambah Buku</h2>

    <form action="/bukus" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text"
                   name="judul"
                   value="{{ old('judul') }}"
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
                   value="{{ old('pengarang') }}"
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
                   value="{{ old('tahun_terbit') }}"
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
                      class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>

            @error('sinopsis')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Data
        </button>

        <a href="/bukus" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

</body>
</html>