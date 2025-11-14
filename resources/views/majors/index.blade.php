<!DOCTYPE html>
<html>
<head>
    <title>Daftar Major</title>
</head>
<body>
    <h1>Daftar Major</h1>

    @if ($message = Session::get('success'))
        <div>
            <p>{{ $message }}</p>
        </div>
    @endif

    <a href="{{ route('majors.create') }}">
        <button>Tambah Major</button>
    </a>
    <br><br>

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Major</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($majors as $major)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $major->major_name }}</td>
                <td>
                    <a href="{{ route('majors.edit', $major->id) }}">
                        <button>Edit</button>
                    </a>
                    <form action="{{ route('majors.destroy', $major->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
