<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'DejaVu Sans', sans-serif;
            background:#ffffff;
            color:#1f2937;
            font-size:12px;
        }

        .page{
            padding:42px;
        }

        /* ================= HEADER ================= */

        .topbar{
            width:100%;
            border-bottom:1px solid #e5e7eb;
            padding-bottom:22px;
            margin-bottom:30px;
        }

        .brand{
            font-size:24px;
            font-weight:800;
            color:#166534;
            letter-spacing:.5px;
        }

        .brand-sub{
            margin-top:6px;
            font-size:11px;
            line-height:1.7;
            color:#6b7280;
        }

        .slip-badge{
            display:inline-block;
            padding:8px 18px;
            background:#fef9c3;
            color:#854d0e;
            border-radius:999px;
            font-size:11px;
            font-weight:700;
        }

        .periode{
            margin-top:10px;
            font-size:11px;
            color:#6b7280;
        }

        /* ================= CARD ================= */

        .card{
            border:1px solid #e5e7eb;
            border-radius:14px;
            padding:22px;
            margin-bottom:22px;
        }

        .section-title{
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.08em;
            color:#6b7280;
            font-weight:700;
            margin-bottom:14px;
        }

        /* ================= INFO ================= */

        .info-table{
            width:100%;
            border-collapse:collapse;
        }

        .info-table td{
            padding:8px 0;
            font-size:12px;
        }

        .info-label{
            width:140px;
            color:#6b7280;
        }

        .info-separator{
            width:10px;
            color:#9ca3af;
        }

        .info-value{
            font-weight:600;
            color:#111827;
        }

        /* ================= SALARY TABLE ================= */

        .salary-table{
            width:100%;
            border-collapse:collapse;
        }

        .salary-table tr{
            border-bottom:1px solid #f3f4f6;
        }

        .salary-table tr:last-child{
            border-bottom:none;
        }

        .salary-table td{
            padding:13px 4px;
            font-size:12px;
        }

        .salary-table td:last-child{
            text-align:right;
            font-weight:600;
        }

        .plus{
            color:#15803d;
        }

        .minus{
            color:#dc2626;
        }

        /* ================= TOTAL ================= */

        .total-box{
            margin-top:26px;
            background:#166534;
            border-radius:16px;
            padding:20px 24px;
        }

        .total-table{
            width:100%;
        }

        .total-label{
            color:#dcfce7;
            font-size:12px;
            font-weight:600;
        }

        .total-value{
            text-align:right;
            color:#ffffff;
            font-size:22px;
            font-weight:800;
        }

        /* ================= SIGNATURE ================= */

        .signature{
            margin-top:55px;
            width:220px;
            margin-left:auto;
            text-align:center;
        }

        .signature-date{
            font-size:11px;
            color:#6b7280;
            margin-bottom:55px;
        }

        .signature-line{
            border-top:1px solid #9ca3af;
            padding-top:8px;
            font-size:11px;
            font-weight:700;
            color:#374151;
        }

        /* ================= FOOTER ================= */

        .footer{
            margin-top:45px;
            padding-top:18px;
            border-top:1px solid #e5e7eb;
            font-size:10px;
            line-height:1.7;
            color:#9ca3af;
        }

    </style>
</head>

<body>

<div class="page">

    {{-- ================= HEADER ================= --}}
    <table class="topbar">

        <tr>

            <td>

                <div class="brand">
                    PAYDAY
                </div>

                <div class="brand-sub">
                    Payroll Management System <br>
                    Jl. Contoh Perusahaan No. 12, Indonesia
                </div>

            </td>

            <td style="text-align:right; vertical-align:top;">

                <div class="">
                    SLIP GAJI
                </div>

                @php
                    $namaBulan = [
                        1=>'Januari',
                        2=>'Februari',
                        3=>'Maret',
                        4=>'April',
                        5=>'Mei',
                        6=>'Juni',
                        7=>'Juli',
                        8=>'Agustus',
                        9=>'September',
                        10=>'Oktober',
                        11=>'November',
                        12=>'Desember'
                    ];
                @endphp

                <div class="periode">
                    Periode:
                    {{ $namaBulan[$salary->bulan] }}
                    {{ $salary->tahun }}
                </div>

            </td>

        </tr>

    </table>


    {{-- ================= INFO KARYAWAN ================= --}}
    <div class="card">

        <div class="section-title">
            Informasi Karyawan
        </div>

        <table class="info-table">

            <tr>

                <td class="info-label">
                    Nama
                </td>

                <td class="info-separator">
                    :
                </td>

                <td class="info-value">
                    {{ $salary->employee->name }}
                </td>

            </tr>

            <tr>

                <td class="info-label">
                    NIP
                </td>

                <td class="info-separator">
                    :
                </td>

                <td class="info-value">
                    {{ $salary->employee->nip }}
                </td>

            </tr>

            <tr>

                <td class="info-label">
                    Jabatan
                </td>

                <td class="info-separator">
                    :
                </td>

                <td class="info-value">
                    {{ $salary->employee->position }}
                </td>

            </tr>

        </table>

    </div>


    {{-- ================= RINCIAN GAJI ================= --}}
    <div class="card">

        <div class="section-title">
            Rincian Penggajian
        </div>

        <table class="salary-table">

            <tr>

                <td>
                    Gaji Pokok
                </td>

                <td>
                    Rp {{ number_format($salary->gaji_pokok,0,',','.') }}
                </td>

            </tr>

            <tr>

                <td>
                    Tunjangan Makan
                </td>

                <td class="plus">
                    + Rp {{ number_format($salary->tunjangan_makan,0,',','.') }}
                </td>

            </tr>

            <tr>

                <td>
                    Tunjangan Transportasi
                </td>

                <td class="plus">
                    + Rp {{ number_format($salary->tunjangan_transportasi,0,',','.') }}
                </td>

            </tr>

            <tr>

                <td>
                    Potongan
                </td>

                <td class="minus">
                    - Rp {{ number_format($salary->potongan,0,',','.') }}
                </td>

            </tr>

        </table>


        {{-- ================= TOTAL ================= --}}
        <div class="total-box">

            <table class="total-table">

                <tr>

                    <td class="total-label">
                        Total Gaji Bersih
                    </td>

                    <td class="total-value">
                        Rp {{ number_format($salary->gaji_bersih,0,',','.') }}
                    </td>

                </tr>

            </table>

        </div>

    </div>


    {{-- ================= TANDA TANGAN ================= --}}
    <div class="signature">

        <div class="signature-date">
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>

        <div class="signature-line">
            HRD PAYDAY
        </div>

    </div>


    {{-- ================= FOOTER ================= --}}
    <div class="footer">

        Dokumen ini dibuat otomatis oleh sistem PAYDAY. <br>
        Slip gaji bersifat rahasia dan hanya digunakan untuk kebutuhan internal perusahaan.

    </div>

</div>

</body>
</html>