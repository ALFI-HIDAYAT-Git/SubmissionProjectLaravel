<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
</head>
<body>
    <h1>Tambah Data Berita</h1>

    <form action="{{ route('berita.store') }}" method="POST">
        @csrf

        <div>
            <label for="judul_berita">Judul Berita</label><br>
            <input type="text" id="judul_berita" name="judul_berita" value="{{ old('judul_berita') }}">
            @error('judul_berita')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label for="isi_berita">Isi Berita</label><br>
            <textarea id="isi_berita" name="isi_berita" rows="5" cols="40">{{ old('isi_berita') }}</textarea>
            @error('isi_berita')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label for="kategori_berita">Kategori Berita</label><br>
            <select id="kategori_berita" name="kategori_berita">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori }}" @selected(old('kategori_berita') === $kategori)>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_berita')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('berita.index') }}">Kembali</a>
    </form>
</body>
</html>