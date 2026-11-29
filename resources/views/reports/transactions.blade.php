
@extends('layouts.app')

@php
    $label = $type === 'incoming' ? 'Barang Masuk' : 'Barang Keluar';

    $fromDate = !empty($filters['from'])
        ? \Carbon\Carbon::parse($filters['from'])->format('d/m/Y')
        : 'Awal';

    $toDate = !empty($filters['to'])
        ? \Carbon\Carbon::parse($filters['to'])->format('d/m/Y')
        : 'Sekarang';

    $reportNumber = 'LAP-' . strtoupper($type) . '-' . now()->format('Ymd-His');
@endphp

@section('title', 'Laporan '.$label)

@section('content')

{{-- =========================================================
    HEADER HALAMAN WEBSITE
========================================================= --}}

<div class="page-head no-print">

    <div>
        <h1 class="page-title">
            Laporan {{ $label }}
        </h1>

        <p class="page-subtitle">
            Rekap transaksi persediaan berdasarkan periode.
        </p>
    </div>

    <div class="actions">

        <button
            type="button"
            class="btn btn-primary"
            onclick="window.print()">
            Cetak / Simpan PDF
        </button>

    </div>

</div>


{{-- =========================================================
    DOKUMEN LAPORAN
========================================================= --}}

<div class="report-page">


    {{-- =====================================================
        KOP PERUSAHAAN
    ====================================================== --}}

    <div class="report-header print-only">

        <div class="company-name">
            PT BESRA UTAMA SINARAN
        </div>

        <div class="company-subtitle">
            ADMINISTRASI PERSEDIAAN BARANG
        </div>

        <div class="header-double-line">
            <span></span>
        </div>


        <div class="report-heading">

            <h1>
                LAPORAN {{ strtoupper($label) }}
            </h1>

            <p>
                Periode {{ $fromDate }} s.d. {{ $toDate }}
            </p>

        </div>


        {{-- INFORMASI LAPORAN --}}

        <div class="report-info">

            <div class="info-box">

                <span class="info-label">
                    NOMOR LAPORAN
                </span>

                <strong>
                    {{ $reportNumber }}
                </strong>

            </div>


            <div class="info-box">

                <span class="info-label">
                    PERIODE
                </span>

                <strong>
                    {{ $fromDate }} - {{ $toDate }}
                </strong>

            </div>


            <div class="info-box">

                <span class="info-label">
                    TOTAL TRANSAKSI
                </span>

                <strong>
                    {{ count($rows) }}
                </strong>

            </div>

        </div>

    </div>


    {{-- =====================================================
        FILTER WEBSITE
    ====================================================== --}}

    <div class="card no-print">

        <div class="card-head">

            <form class="filters">

                <div class="form-group">

                    <label class="label">
                        Dari Tanggal
                    </label>

                    <input
                        class="input"
                        type="date"
                        name="from"
                        value="{{ $filters['from'] ?? '' }}"
                    >

                </div>


                <div class="form-group">

                    <label class="label">
                        Sampai Tanggal
                    </label>

                    <input
                        class="input"
                        type="date"
                        name="to"
                        value="{{ $filters['to'] ?? '' }}"
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-secondary">
                    Tampilkan
                </button>


                <a
                    class="btn btn-secondary"
                    href="{{ route('reports.transactions', $type) }}">
                    Reset
                </a>

            </form>

        </div>

    </div>


    {{-- =====================================================
        RINGKASAN
    ====================================================== --}}

    <div class="summary print-only">

        <div class="summary-title">
            RINGKASAN LAPORAN
        </div>

        <div class="summary-grid">

            <div>
                <span>Jenis Laporan</span>
                <strong>{{ $label }}</strong>
            </div>

            <div>
                <span>Periode</span>
                <strong>{{ $fromDate }} s.d. {{ $toDate }}</strong>
            </div>

            <div>
                <span>Total Transaksi</span>
                <strong>{{ count($rows) }} Transaksi</strong>
            </div>

        </div>

    </div>


    {{-- =====================================================
        TABEL TRANSAKSI
    ====================================================== --}}

    <div class="card report-card">

        <div class="table-wrap">

            <table class="table professional-table">

                <thead>

                    <tr>

                        <th class="no-column">
                            NO
                        </th>

                        <th class="transaction-column">
                            NOMOR / TANGGAL
                        </th>

                        <th class="partner-column">
                            {{ strtoupper($type === 'incoming' ? 'PEMASOK' : 'TUJUAN') }}
                        </th>

                        <th class="items-column">
                            DETAIL BARANG
                        </th>

                        <th class="staff-column">
                            PETUGAS
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($rows as $i => $r)

                        <tr>

                            {{-- NOMOR --}}
                            <td class="text-center number-cell">

                                {{ $i + 1 }}

                            </td>


                            {{-- NOMOR TRANSAKSI --}}
                            <td>

                                <div class="transaction-number">
                                    {{ $r['number'] }}
                                </div>

                                <div class="transaction-date">
                                    {{ $r['date'] }}
                                </div>

                            </td>


                            {{-- PEMASOK / TUJUAN --}}
                            <td>

                                <div class="partner">
                                    {{ $r['partner'] }}
                                </div>

                            </td>


                            {{-- DETAIL BARANG --}}
                            <td>

                                <div class="items-list">

                                    @foreach($r['details'] as $d)

                                        <div class="item-row">

                                            <span class="item-name">
                                                {{ $d['item'] }}
                                            </span>

                                            <span class="item-qty">
                                                {{ $d['quantity'] }}
                                                {{ $d['unit'] }}
                                            </span>

                                        </div>

                                    @endforeach

                                </div>

                            </td>


                            {{-- PETUGAS --}}
                            <td>

                                <div class="staff">
                                    {{ $r['user'] }}
                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="empty">

                                Tidak ada transaksi pada periode
                                {{ $fromDate }} s.d. {{ $toDate }}.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =================================================
            TOTAL LAPORAN
        ================================================== --}}

        <div class="report-total">

            <div class="total-left">

                <span>
                    TOTAL TRANSAKSI
                </span>

                <strong>
                    {{ count($rows) }}
                </strong>

            </div>


            <div class="total-right">

                Dicetak oleh:
                <strong>
                    {{ auth()->user()->name }}
                </strong>

            </div>

        </div>

    </div>


    {{-- =====================================================
        CATATAN
    ====================================================== --}}

    <div class="report-note print-only">

        <strong>Catatan:</strong>

        Laporan ini merupakan rekap transaksi persediaan
        yang tercatat pada sistem sesuai periode yang dipilih.

    </div>


    {{-- =====================================================
        TANDA TANGAN
    ====================================================== --}}

    <div class="signature-section print-only">

        <div class="signature-date">
            {{ now()->format('d F Y') }}
        </div>


        <div class="signature-grid">


            {{-- PENANGGUNG JAWAB --}}

            <div class="signature-box">

                <div class="signature-label">
                    Mengetahui,
                </div>

                <div class="signature-role">
                    Penanggung Jawab
                </div>


                <div class="signature-space">
                </div>


                <div class="signature-name">
                    ______________________________
                </div>

            </div>


            {{-- PETUGAS --}}

            <div class="signature-box">

                <div class="signature-label">
                    Dibuat oleh,
                </div>

                <div class="signature-role">

                    {{ $type === 'incoming'
                        ? 'Petugas Barang Masuk'
                        : 'Petugas Barang Keluar'
                    }}

                </div>


                <div class="signature-space">
                </div>


                <div class="signature-name">
                    {{ auth()->user()->name }}
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
        FOOTER
    ====================================================== --}}

    <div class="report-footer print-only">

        <div>
            PT BESRA UTAMA SINARAN
        </div>

        <div>
            {{ $label }} • {{ now()->format('d/m/Y H:i') }}
        </div>

    </div>

</div>


{{-- =========================================================
    CSS LAPORAN PROFESIONAL
========================================================= --}}

<style>

/* =========================================================
   DEFAULT
========================================================= */

.print-only {
    display: none;
}


/* =========================================================
   HALAMAN LAPORAN
========================================================= */

.report-page {
    width: 100%;
    max-width: 100%;
}


/* =========================================================
   HEADER PERUSAHAAN
========================================================= */

.report-header {
    width: 100%;
    margin-bottom: 16px;
}

.company-name {
    text-align: center;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 1px;
    line-height: 1.2;
}

.company-subtitle {
    text-align: center;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
    margin-top: 4px;
}

.header-double-line {
    position: relative;
    height: 7px;
    margin-top: 10px;
    border-top: 2px solid #222;
    border-bottom: 1px solid #222;
}

.header-double-line span {
    display: none;
}


/* =========================================================
   JUDUL
========================================================= */

.report-heading {
    text-align: center;
    margin: 14px 0;
}

.report-heading h1 {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: 0.7px;
}

.report-heading p {
    margin: 4px 0 0;
    font-size: 10.5px;
    color: #444;
}


/* =========================================================
   INFORMASI LAPORAN
========================================================= */

.report-info {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 8px;
    margin-bottom: 15px;
}

.info-box {
    border: 1px solid #cfcfcf;
    padding: 7px 9px;
    min-height: 38px;
}

.info-label {
    display: block;
    font-size: 8px;
    color: #666;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 3px;
}

.info-box strong {
    font-size: 10px;
    font-weight: 700;
}


/* =========================================================
   RINGKASAN
========================================================= */

.summary {
    border: 1px solid #bdbdbd;
    margin-bottom: 12px;
}

.summary-title {
    padding: 6px 9px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.8px;
    border-bottom: 1px solid #ccc;
    background: #f3f3f3;
}

.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr 1fr;
}

.summary-grid > div {
    padding: 7px 9px;
    border-right: 1px solid #ddd;
}

.summary-grid > div:last-child {
    border-right: none;
}

.summary-grid span {
    display: block;
    font-size: 8.5px;
    color: #666;
    margin-bottom: 2px;
}

.summary-grid strong {
    font-size: 10px;
}


/* =========================================================
   TABEL
========================================================= */

.report-card {
    border: none;
    box-shadow: none;
}

.professional-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.professional-table thead th {
    background: #eeeeee;
    border: 1px solid #999;
    padding: 7px 6px;
    font-size: 9px;
    font-weight: 800;
    text-align: left;
    vertical-align: middle;
    letter-spacing: 0.3px;
}

.professional-table tbody td {
    border: 1px solid #c7c7c7;
    padding: 7px 6px;
    font-size: 9.5px;
    vertical-align: top;
    line-height: 1.35;
}

.professional-table tbody tr:nth-child(even) {
    background: #fafafa;
}

.professional-table tbody tr {
    page-break-inside: avoid;
    break-inside: avoid;
}


/* KOLOM */

.no-column {
    width: 7%;
    text-align: center !important;
}

.transaction-column {
    width: 19%;
}

.partner-column {
    width: 19%;
}

.items-column {
    width: 39%;
}

.staff-column {
    width: 16%;
}


/* NOMOR */

.number-cell {
    font-weight: 700;
    font-size: 9px !important;
}


/* TRANSAKSI */

.transaction-number {
    font-weight: 800;
    font-size: 9.5px;
}

.transaction-date {
    color: #666;
    font-size: 8.5px;
    margin-top: 3px;
}


/* PARTNER */

.partner {
    font-weight: 600;
}


/* BARANG */

.items-list {
    width: 100%;
}

.item-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
    padding: 2px 0;
}

.item-row:not(:last-child) {
    border-bottom: 1px dotted #d3d3d3;
    margin-bottom: 2px;
    padding-bottom: 3px;
}

.item-name {
    flex: 1;
}

.item-qty {
    white-space: nowrap;
    font-weight: 800;
}


/* PETUGAS */

.staff {
    font-weight: 600;
}


/* =========================================================
   TOTAL
========================================================= */

.report-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #999;
    border-top: none;
    padding: 8px 10px;
}

.total-left {
    display: flex;
    align-items: center;
    gap: 8px;
}

.total-left span {
    font-size: 8.5px;
    font-weight: 700;
    color: #555;
}

.total-left strong {
    font-size: 13px;
}

.total-right {
    font-size: 8.5px;
    color: #555;
}

.total-right strong {
    color: #111;
}


/* =========================================================
   CATATAN
========================================================= */

.report-note {
    margin-top: 12px;
    padding: 8px 10px;
    border-left: 3px solid #555;
    background: #f8f8f8;
    font-size: 8.5px;
    line-height: 1.5;
}


/* =========================================================
   TANDA TANGAN
========================================================= */

.signature-section {
    margin-top: 34px;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
}

.signature-date {
    text-align: right;
    font-size: 9.5px;
    margin-bottom: 5px;
}

.signature-grid {
    display: flex;
    justify-content: space-between;
    width: 100%;
}

.signature-box {
    width: 38%;
    text-align: center;
    font-size: 9.5px;
}

.signature-label {
    margin-bottom: 2px;
}

.signature-role {
    font-weight: 700;
}

.signature-space {
    height: 62px;
}

.signature-name {
    font-weight: 700;
    text-decoration: underline;
}


/* =========================================================
   FOOTER
========================================================= */

.report-footer {
    display: flex;
    justify-content: space-between;
    border-top: 1px solid #aaa;
    margin-top: 25px;
    padding-top: 6px;
    font-size: 7.5px;
    color: #666;
}


/* =========================================================
   PRINT
========================================================= */

@media print {

    /* A4 PORTRAIT */

    @page {
        size: A4 portrait;
        margin: 12mm 12mm 14mm 12mm;
    }


    /* HILANGKAN WEBSITE */

    .no-print {
        display: none !important;
    }


    /* TAMPILKAN LAPORAN */

    .print-only {
        display: block !important;
    }


    body {
        background: #fff !important;
        color: #111 !important;
        font-family: Arial, Helvetica, sans-serif !important;
        margin: 0 !important;
    }


    .report-page {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }


    /* Hilangkan style card */

    .card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }


    .table-wrap {
        overflow: visible !important;
    }


    /* Header tabel otomatis muncul
       di halaman berikutnya */

    .professional-table thead {
        display: table-header-group;
    }


    /* Baris tidak dipotong */

    .professional-table tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    /* Ringkasan jangan terpotong */

    .summary {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    /* Tanda tangan jangan terpotong */

    .signature-section {
        display: block !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    .signature-grid {
        display: flex !important;
    }


    /* Footer */

    .report-footer {
        display: flex !important;
    }


    /* Warna header tabel tetap tercetak */

    .professional-table thead th,
    .summary-title {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        background: #eeeeee !important;
    }


    /* Zebra tabel */

    .professional-table tbody tr:nth-child(even) {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        background: #fafafa !important;
    }


    /* Hindari tabel terlalu rapat */

    .professional-table {
        page-break-inside: auto;
    }


    /* Link tidak diberi URL oleh browser */

    a {
        color: inherit !important;
        text-decoration: none !important;
    }

}

</style>

@endsection

