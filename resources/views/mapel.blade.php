<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mata Pelajaran</title>
</head>
<body>
    <h1>Daftar Mata Pelajaran</h1>

    <ul>
        @foreach($mapel as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
</body>
</html>