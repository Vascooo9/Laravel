<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h3>Create Volume Limas Segi Empat</h3>
    <form action="{{ route('pesertapelatihan.store') }}
    " method="post">
    @csrf
    <label for="">jurusan</label><br>
    <input type="text" name="jurusan" required><br> <br>
    <label for="">gelombang</label> <br>
    <input type="text" name="gelombang" required><br> <br>
    <label for="">Nama Lengkap</label> <br>
    <input type="text" name="nama_lengkap" required><br> <br>
    <label for="">Nik</label>
    <input type="number" step="any" name="nik" required><br>
    <label for="">KK</label>
    <input type="number" step="any" name="kartu_keluarga" required><br>
    <label for="">Jenis Kelamin</label>
    <select name="jenis_kelamin" id="">
        <option value="">--Pilih jenis Kelamin--</option>
        <option value="Laki-Laki">Laki Laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
    <label for="">Tempat Lahir</label>
    <input type="text" step="any" name="tempat_lahir" required><br>
    <label for="">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" required><br>
    <label for="">Pendidikan Terakhir</label>
    <input type="text" name="pendidikan_terakhir" required><br>
    <label for="">Nama Sekolah</label>
    <input type="text" name="nama_sekolah" required><br>
    <label for="">Kejuruan</label>
    <input type="text" name="kejuruan" required><br>
    <label for="">Nomor Hp</label>
    <input type="number" name="nomor_hp" required><br>
    <label for="">Email</label>
    <input type="text" name="email" required><br>
    <label for="">Aktivitas Saat Ini</label>
    <input type="text" name="aktivitas_saat_ini" required><br>
    <label for="">Status</label>
    <select name="status" id="">
        <option value="">--Pilih--</option>
        <option value="aktif">Aktif</option>
        <option value="tidak-aktif">Tidak Aktif</option>
    </select>
    
    <button type="submit">Simpan</button>
    </form>
</body>
</html>