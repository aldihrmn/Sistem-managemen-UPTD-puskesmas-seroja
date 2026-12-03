<style>
    .rpt {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        color: #1f2937;
    }

    .rpt h1 {
        font-size: 19px;
        font-weight: bold;
        margin: 0 0 4px;
        color: #14532d;
    }

    .rpt h3 {
        font-size: 13px;
        margin: 22px 0 8px;
        color: #14532d;
    }

    .rpt table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .rpt th,
    .rpt td {
        border: 1px solid #d1d5db;
        padding: 6px;
        text-align: left;
    }

    .rpt th {
        background: #dcfce7;
        color: #14532d;
        font-weight: bold;
    }

    .rpt td.n {
        text-align: center;
    }

    .rpt tr.total td {
        font-weight: bold;
        background: #f0fdf4;
    }

    .rpt .muted {
        color: #6b7280;
    }

    .rpt .summary {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 15px 0;
    }

    .rpt .summary-item {
        border: 1px solid #d1d5db;
        padding: 10px;
        min-width: 120px;
        border-radius: 5px;
    }

    .rpt .summary-number {
        font-size: 18px;
        font-weight: bold;
        color: #166534;
    }

    @media print {
        .rpt {
            font-size: 9px;
        }

        .rpt th,
        .rpt td {
            padding: 4px;
        }
    }
</style>

@php
    $cols = \App\Services\ReportService::columns();
    $rows = $report['rows'];
@endphp

<div class="rpt">

    <div style="text-align:center; margin-bottom:15px;">
        <h1>{{ $institution }}</h1>

        <div style="font-size:15px; font-weight:bold;">
            LAPORAN ADMINISTRASI PEGAWAI
        </div>

        <div>
            Periode: {{ $periodLabel }}
        </div>

        <div class="muted">
            Dibuat: {{ $generatedAt->format('d/m/Y H:i') }}
            oleh {{ $creator }}
        </div>
    </div>

    <hr style="border:0; border-top:2px solid #166534;">

    <h3>Ringkasan Laporan</h3>

    <div class="summary">

        <div class="summary-item">
            <div class="muted">Pegawai Aktif</div>
            <div class="summary-number">
                {{ $report['activeCount'] }}
            </div>
        </div>

        <div class="summary-item">
            <div class="muted">Jadwal Aktif</div>
            <div class="summary-number">
                {{ $report['totals']['scheduled'] }}
            </div>
        </div>

        <div class="summary-item">
            <div class="muted">Pengajuan Jadwal</div>
            <div class="summary-number">
                {{ $report['totals']['req_total'] }}
            </div>
        </div>

        <div class="summary-item">
            <div class="muted">Pengajuan Cuti</div>
            <div class="summary-number">
                {{ $report['totals']['cuti'] }}
            </div>
        </div>

        <div class="summary-item">
            <div class="muted">Pengajuan Izin</div>
            <div class="summary-number">
                {{ $report['totals']['izin'] }}
            </div>
        </div>

        <div class="summary-item">
            <div class="muted">Pengajuan Sakit</div>
            <div class="summary-number">
                {{ $report['totals']['sakit'] }}
            </div>
        </div>

    </div>

    <h3>A. Rekapitulasi Data Pegawai</h3>

    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>

                @foreach($cols as $label => $key)
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse($rows as $i => $row)
                <tr>
                    <td class="n">{{ $i + 1 }}</td>

                    @foreach($cols as $key)
                        <td class="{{ is_numeric($row[$key]) ? 'n' : '' }}">
                            {{ $row[$key] }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($cols) + 1 }}" style="text-align:center;">
                        Tidak ada data pegawai pada periode ini.
                    </td>
                </tr>
            @endforelse

            @if($rows->count())
                <tr class="total">
                    <td colspan="7">TOTAL</td>

                    @foreach(array_slice(array_values($cols), 6) as $key)
                        <td class="n">
                            {{ $report['totals'][$key] ?? 0 }}
                        </td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>

    <h3>B. Rekapitulasi Berdasarkan Unit Kerja</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Unit Kerja</th>
                <th>Jumlah Pegawai</th>
                <th>Jadwal Aktif</th>
                <th>Jadwal Dibatalkan</th>
                <th>Pengajuan Jadwal</th>
                <th>Disetujui</th>
                <th>Ditolak</th>
                <th>Menunggu</th>
                <th>Cuti</th>
                <th>Izin</th>
                <th>Sakit</th>
            </tr>
        </thead>

        <tbody>
            @forelse($report['byDept'] as $i => $department)
                <tr>
                    <td class="n">{{ $i + 1 }}</td>

                    <td>{{ $department['department'] }}</td>

                    @foreach([
                        'employees',
                        'scheduled',
                        'cancelled',
                        'req_total',
                        'req_approved',
                        'req_rejected',
                        'req_pending',
                        'cuti',
                        'izin',
                        'sakit'
                    ] as $key)
                        <td class="n">
                            {{ $department[$key] }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align:center;">
                        Tidak ada data unit kerja.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>C. Keterangan Laporan</h3>

    <p class="muted">
        1. Jadwal aktif merupakan jumlah jadwal kerja pegawai
        dengan status aktif pada periode laporan.
    </p>

    <p class="muted">
        2. Jadwal dibatalkan merupakan jumlah jadwal kerja
        yang memiliki status dibatalkan.
    </p>

    <p class="muted">
        3. Pengajuan jadwal merupakan jumlah permohonan
        perubahan, penambahan, pertukaran, atau pembatalan jadwal.
    </p>

    <p class="muted">
        4. Cuti, izin, dan sakit merupakan jumlah pengajuan
        berdasarkan rentang tanggal yang beririsan dengan
        periode laporan.
    </p>

    <p class="muted">
        5. Status pengajuan terdiri dari menunggu, disetujui,
        ditolak, dan dibatalkan. Pengajuan dibatalkan tetap
        tercakup dalam total pengajuan.
    </p>

    <br>

    <div style="text-align:right; margin-top:25px;">
        <div>
            Puskesmas Seroja
        </div>

        <br><br><br>

        <div>
            (........................................)
        </div>
    </div>

</div>
