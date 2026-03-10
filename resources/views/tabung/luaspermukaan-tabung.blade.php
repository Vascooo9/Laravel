<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="{{ url('navbar') }}">Kembali</a>
    <form action="{{ route('luaspermukaantabung.store') }}" method="post">
        @csrf
        <label for="">Volume Tabung</label><br>
    <input type="number" name="jarijari" required><br>
    <input type="number" name="tinggi" required><br>
    <button type="submit">Hitung</button>
    </form>
    @isset($hasil)
        <h3>Hasil : {{ $hasil }}</h3>
    @endisset    
</body>
</html>