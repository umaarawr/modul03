<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Dosen</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(120deg, #fff8e1, #f1f5f9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 500px;
        }

        .header {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #1f2937;
            padding: 30px;
            border-radius: 18px 18px 0 0;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .header p {
            margin-top: 6px;
            font-size: 14px;
            opacity: 0.9;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .section {
            margin-bottom: 25px;
        }

        .section h2 {
            font-size: 16px;
            color: #d97706;
            margin-bottom: 14px;
            border-left: 4px solid #f59e0b;
            padding-left: 10px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #fde68a;
        }

        .row span {
            color: #92400e;
            font-weight: 600;
        }

        .row p {
            margin: 0;
            color: #1f2937;
            text-align: right;
            max-width: 60%;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #9a3412;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Profil Dosen</h1>
        <p>Fakultas Ilmu Komputer – UNSRI</p>
    </div>

    <div class="card">

        <div class="section">
            <h2>Data Dosen</h2>

            <div class="row">
                <span>Nama</span>
                <p>{{ $nama }}</p>
            </div>

            <div class="row">
                <span>NIP</span>
                <p>{{ $nip }}</p>
            </div>

            <div class="row">
                <span>Mata Kuliah</span>
                <p>{{ $mata_kuliah }}</p>
            </div>

            <div class="row">
                <span>Email</span>
                <p>{{ $email }}</p>
            </div>
        </div>

        <div class="section">
            <h2>Mahasiswa</h2>

            <div class="row">
                <span>Nama Mahasiswa</span>
                <p>{{ $nama_mahasiswa }}</p>
            </div>
        </div>

        <div class="footer">
            © {{ date('Y') }} Sistem Informasi Akademik UNSRI
        </div>

    </div>
</div>

</body>
</html>
