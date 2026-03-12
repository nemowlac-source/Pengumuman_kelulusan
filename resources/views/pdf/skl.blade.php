<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Lulus - {{ $siswa->nama_lengkap }}</title>
    <style>
        /* CSS Standar untuk DOMPDF */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 2cm;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px solid black;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-surat h2,
        .kop-surat h3,
        .kop-surat p {
            margin: 0;
        }

        .judul-surat {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
        }

        .tabel-identitas {
            width: 100%;
            margin-bottom: 20px;
        }

        .tabel-identitas td {
            vertical-align: top;
            padding: 2px 0;
        }

        .kolom-kiri {
            width: 30%;
        }

        .kolom-tengah {
            width: 5%;
        }

        .ttd-container {
            width: 100%;
            margin-top: 50px;
        }

        .ttd-box {
            float: right;
            width: 40%;
            text-align: left;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

    </style>
</head>
<body>

    <div class="kop-surat">
        <h3>PEMERINTAH PROVINSI JAWA TIMUR</h3>
        <h2>DINAS PENDIDIKAN</h2>
        <h3>SMK NEGERI CONTOH</h3>
        <p>Jl. Pendidikan No. 123, Telp. (031) 123456</p>
        <p>Website: www.smkncontoh.sch.id | Email: info@smkncontoh.sch.id</p>
    </div>

    <div class="judul-surat">
        SURAT KETERANGAN LULUS
    </div>

    <p>Kepala SMK Negeri Contoh menerangkan dengan sesungguhnya bahwa:</p>

    <table class="tabel-identitas">
        <tr>
            <td class="kolom-kiri">Nama Lengkap</td>
            <td class="kolom-tengah">:</td>
            <td><strong>{{ $siswa->nama_lengkap }}</strong></td>
        </tr>
        <tr>
            <td class="kolom-kiri">NISN / NIS</td>
            <td class="kolom-tengah">:</td>
            <td>{{ $siswa->nisn }}</td>
        </tr>
        <tr>
            <td class="kolom-kiri">Tanggal Lahir</td>
            <td class="kolom-tengah">:</td>
            <td>{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <p>Berdasarkan hasil rapat Pleno Dewan Guru tentang penetapan kelulusan, siswa tersebut di atas dinyatakan:</p>

    <div style="text-align: center; font-size: 16pt; font-weight: bold; margin: 20px 0;">
        LULUS
    </div>

    <p>Dengan nilai akhir sebesar <strong>{{ $siswa->kelulusan->nilai_akhir }}</strong>.</p>

    <p>Demikian Surat Keterangan Lulus ini dibuat agar dapat digunakan sebagaimana mestinya.</p>

    <div class="ttd-container clearfix">
        <div class="ttd-box">
            <p>Surabaya, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Sekolah,</p>
            <br><br>
            <p><strong><u>Drs. Hendra Wijaya, M.Pd</u></strong><br>
                NIP. 19700101 199512 1 001</p>
        </div>
    </div>

</body>
</html>
