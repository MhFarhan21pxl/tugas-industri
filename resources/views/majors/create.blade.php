<!DOCTYPE html>
<html>
<head>
    <title>Tambah Major</title>
</head>
<body>
    <h1>Tambah Major Baru</h1>

    @if ($errors->any())
        <div style="background-color: salmon; padding: 10px; margin-bottom: 10px;">
            <strong>Error:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('majors.store') }}" method="POST">
        @csrf
        <div>
            <label for="major_name">Nama Major:</label>
            <input type="text" name="major_name" id="major_name" value="{{ old('major_name') }}" required>
            @error('major_name')
                <small style="color: red;">{{ $message }}</small>
            @enderror
        </div>
        <br>
        <button type="submit">Simpan</button>
        <a href="{{ route('majors.index') }}">
            <button type="button">Kembali</button>
        </a>
    </form>
</body>
</html>
