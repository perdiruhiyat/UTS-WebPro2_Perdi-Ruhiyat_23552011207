<!DOCTYPE html>
<html>

<head>
    <title>Print Mahasiswa</title>
</head>

<body onload="window.print()">
    <h1>Data Mahasiswa</h1>
    <table border="1" width="100%" cellspacing="0" cellpadding="5">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->email }}</td>
                    <td>{{ $mhs->jurusan->nama_jurusan ?? '-'}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>