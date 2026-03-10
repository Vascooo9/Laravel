<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Peserta Pelatihan</h2>
    <a href="{{ route('pesertapelatihan.create') }}">Create</a>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Jurusan</th>
            <th>Gelombang</th>
            <th>Nama Lengkap</th>
            <th>Nik</th>
            <th>kartu Keluarga</th>
            <th>Jenis Kelamin</th>
            <th>Tempat Lahir</th>
            <th>Pendidikan Terakhir</th>
            <th>Nama Sekolah</th>
            <th>Kejuruan</th>
            <th>Nomor Hp</th>
            <th>Email</th>
            <th>Aktivitas Saat Ini</th>
            <th>Status</th>
        </tr>
        @foreach ($peserta as $index => $v )    
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $v->jurusan }}</td>
            <td>{{ $v->gelombang }}</td>
            <td>{{ $v->namalengkap }}</td>
            <td>{{ $v->nik }}</td>
            <td>{{ $v->kk }}</td>
            <td>{{ $v->jeniskelamin }}</td>
            <td>{{ $v->tempatlahir }}</td>
            <td>{{ $v->pendidikanterakhir }}</td>
            <td>{{ $v->namasekolah }}</td>
            <td>{{ $v->kejuruan }}</td>
            <td>{{ $v->nomorhp }}</td>
            <td>{{ $v->email }}</td>
            <td>{{ $v->aktivitasSaatIni }}</td>
            <td>{{ $v->status }}</td>
            <td>
                <a href="{{ route('pesertapelatihan.edit', $v->id) }}">Edit</a>
                <form action="{{ route('pesertapelatihan.destroy', $v->id) }}" method="post" onclick="return confirm('Yakin ingin di delete?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>