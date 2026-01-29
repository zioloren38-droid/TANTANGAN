<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Detail Siswa</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $student->nama }}</h5>
                <p class="card-text"><strong>NISN:</strong> {{ $student->nisn }}</p>
                <p class="card-text"><strong>Umur:</strong> {{ $student->umur }}</p>
                <p class="card-text"><strong>Alamat:</strong> {{ $student->alamat }}</p>
                <p class="card-text"><strong>Jurusan:</strong> {{ $student->jurusan }}</p>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
