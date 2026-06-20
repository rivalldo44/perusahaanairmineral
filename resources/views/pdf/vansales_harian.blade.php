
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">

    <title>
        Laporan Harian Van Sales
    </title>

    <style>

        body{
            font-family: sans-serif;
            font-size: 13px;
        }

        h1{
            margin-bottom: 5px;
        }

        p{
            margin: 3px 0;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td{
            border: 1px solid #000;
        }

        th{
            background: #f1f5f9;
        }

        th, td{
            padding: 10px;
            text-align: left;
        }

        .text-center{
            text-align: center;
        }

        .total{
            margin-top: 20px;
            font-size: 15px;
            font-weight: bold;
        }

    </style>

</head>

<body>

    <h1>
        LAPORAN HARIAN VAN SALES
    </h1>

    <p>
        <strong>Van Sales :</strong>
        {{ $vansales }}
    </p>

    <p>
        <strong>Driver :</strong>
        {{ $driver }}
    </p>

    <p>
        <strong>Tanggal :</strong>
        {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}
    </p>

    <table>

        <thead>

            <tr>

                <th width="5%">
                    No
                </th>

                <th>
                    Surat Jalan
                </th>

                <th>
                    Trip
                </th>

                <th>
                    Jumlah Galon
                </th>

                <th>
                    Jam Berangkat
                </th>

                <th>
                    Status
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($data as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->surat_jalan }}
                    </td>

                    <td>
                        {{ $item->trip }}
                    </td>

                    <td>
                        {{ number_format($item->jumlah_galon) }}
                        Galon
                    </td>

                    <td>
                        {{ $item->jam_keberangkatan }}
                    </td>

                    <td>
                        {{ $item->status }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        Tidak ada transaksi pada tanggal ini

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="total">

        Total Distribusi :
        {{ number_format($totalGalon) }}
        Galon

    </div>

</body>
</html>