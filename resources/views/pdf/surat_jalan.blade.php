<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan</title>

    <style>

        body{
            font-family: sans-serif;
            color: #1e293b;
        }

        .container{
            width: 100%;
        }

        .header{
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1{
            margin: 0;
            font-size: 28px;
        }

        .header p{
            margin: 5px 0;
            color: #64748b;
        }

        .table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td{
            border: 1px solid #cbd5e1;
            padding: 12px;
            text-align: left;
        }

        .table th{
            background: #f1f5f9;
        }

        .footer{
            margin-top: 60px;
            width: 100%;
        }

        .signature{
            width: 250px;
            text-align: center;
            float: right;
        }

    </style>

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <h1>SURAT JALAN DISTRIBUSI</h1>

        <p>
            Sistem Informasi Distribusi Air Mineral
        </p>

    </div>

    <!-- TABLE -->
    <table class="table">

        <tr>
            <th width="35%">Tanggal</th>
            <td>
                {{ $distribusi->created_at->format('d M Y') }}
            </td>
        </tr>

        <tr>
            <th>Nomor Surat Jalan</th>
            <td>
                {{ $distribusi->surat_jalan }}
            </td>
        </tr>

        <tr>
            <th>Nama Supir</th>
            <td>
                {{ $distribusi->nama_supir }}
            </td>
        </tr>

        <tr>
            <th>Nomor BP</th>
            <td>
                {{ $distribusi->no_bp }}
            </td>
        </tr>

        <tr>
            <th>Trip</th>
            <td>
                {{ $distribusi->trip }}
            </td>
        </tr>

        <tr>
            <th>Jumlah Galon</th>
            <td>
                {{ number_format($distribusi->jumlah_galon) }} Galon
            </td>
        </tr>

        <tr>
            <th>Jam Keberangkatan</th>
            <td>
                {{ $distribusi->jam_keberangkatan }}
            </td>
        </tr>

    </table>

    <!-- TANDA TANGAN -->
    <div class="footer">

        <div class="signature">

            <p>
                Batam, {{ date('d M Y') }}
            </p>

            <br><br><br>

            <p>
                ______________________
            </p>

            <p>
                Admin Gudang
            </p>

        </div>

    </div>

</div>

</body>
</html>