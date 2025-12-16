<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Daftar Tamu</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Status Hadir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tamus as $index => $tamu)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $tamu->nama }}</td>
                <td>{{ $tamu->alamat }}</td>
                <td>{{ $tamu->status_hadir }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
