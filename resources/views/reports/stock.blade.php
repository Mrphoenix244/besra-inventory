
@extends('layouts.app')

@php
    $reportNumber = 'STK-' . now()->format('Ymd-His');

    $totalItems = count($rows);

    $lowStockCount = collect($rows)
        ->filter(function ($r) {
            return $r['status'] !== 'Aman';
        })
        ->count();

    $safeStockCount = $totalItems - $lowStockCount;
@endphp

@section('title', 'Laporan Stok')

@section('content')

{{-- =========================================================
    HEADER HALAMAN WEBSITE
========================================================= --}}

<div class="page-head no-print">

    <div>
        <h1 class="page-title">
            Laporan Stok Persediaan
        </h1>

        <p class="page-subtitle">
            Posisi stok persediaan saat laporan ditampilkan.
        </p>
    </div>

    <div class="actions">

        <a
            class="btn btn-success"
            href="{{ route('reports.stock.csv', $filters) }}">
            Unduh CSV/Excel
        </a>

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

<div class="stock-report">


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

        <div class="header-line"></div>


        <div class="report-title">

            <h1>
                LAPORAN STOK PERSEDIAAN
            </h1>

            <p>
                Posisi stok persediaan saat laporan ditampilkan
            </p>

        </div>


        {{-- INFORMASI LAPORAN --}}

        <div class="report-information">

            <div class="information-item">

                <span>
                    NOMOR LAPORAN
                </span>

                <strong>
                    {{ $reportNumber }}
                </strong>

            </div>


            <div class="information-item">

                <span>
                    TANGGAL LAPORAN
                </span>

                <strong>
                    {{ now()->format('d/m/Y') }}
                </strong>

            </div>


            <div class="information-item">

                <span>
                    WAKTU CETAK
                </span>

                <strong>
                    {{ now()->format('H:i') }} WIB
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
                        Pencarian
                    </label>

                    <input
                        class="input"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Kode atau nama barang"
                    >

                </div>


                <div class="form-group">

                    <label class="label">
                        Kondisi
                    </label>

                    <select
                        class="select"
                        name="low_stock">

                        <option value="">
                            Semua stok
                        </option>

                        <option
                            value="1"
                            @selected(!empty($filters['low_stock'] ?? ''))>
                            Stok minimum saja
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="btn btn-secondary">
                    Tampilkan
                </button>


                <a
                    class="btn btn-secondary"
                    href="{{ route('reports.stock') }}">
                    Reset
                </a>

            </form>

        </div>

    </div>


    {{-- =====================================================
        RINGKASAN LAPORAN
    ====================================================== --}}

    <div class="summary-section print-only">

        <div class="summary-heading">
            RINGKASAN PERSEDIAAN
        </div>

        <div class="summary-grid">

            <div class="summary-item">

                <span>
                    TOTAL JENIS BARANG
                </span>

                <strong>
                    {{ $totalItems }}
                </strong>

            </div>


            <div class="summary-item">

                <span>
                    STOK AMAN
                </span>

                <strong>
                    {{ $safeStockCount }}
                </strong>

            </div>


            <div class="summary-item">

                <span>
                    PERLU PERHATIAN
                </span>

                <strong>
                    {{ $lowStockCount }}
                </strong>

            </div>

        </div>

    </div>


    {{-- =====================================================
        TABEL STOK
    ====================================================== --}}

    <div class="card stock-card">

        <div class="table-wrap">

            <table class="table stock-table">

                <thead>

                    <tr>

                        <th class="col-no">
                            NO.
                        </th>

                        <th class="col-code">
                            KODE
                        </th>

                        <th class="col-name">
                            NAMA BARANG
                        </th>

                        <th class="col-category">
                            KATEGORI
                        </th>

                        <th class="col-unit">
                            SATUAN
                        </th>

                        <th class="col-stock text-right">
                            STOK
                        </th>

                        <th class="col-min text-right">
                            MINIMUM
                        </th>

                        <th class="col-status">
                            STATUS
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($rows as $i => $r)

                        <tr>

                            {{-- NO --}}
                            <td class="text-center no-cell">

                                {{ $i + 1 }}

                            </td>


                            {{-- KODE --}}
                            <td>

                                <strong class="item-code">
                                    {{ $r['code'] }}
                                </strong>

                            </td>


                            {{-- NAMA --}}
                            <td>

                                <strong class="item-name">
                                    {{ $r['name'] }}
                                </strong>

                            </td>


                            {{-- KATEGORI --}}
                            <td>

                                {{ $r['category'] }}

                            </td>


                            {{-- SATUAN --}}
                            <td class="text-center">

                                {{ $r['unit'] }}

                            </td>


                            {{-- STOK --}}
                            <td class="text-right">

                                <strong class="stock-value
                                    {{ $r['status'] === 'Aman'
                                        ? 'stock-safe'
                                        : 'stock-warning'
                                    }}">

                                    {{ $r['stock'] }}

                                </strong>

                            </td>


                            {{-- MINIMUM --}}
                            <td class="text-right">

                                {{ $r['minimum'] }}

                            </td>


                            {{-- STATUS --}}
                            <td>

                                @if($r['status'] === 'Aman')

                                    <span class="status-badge status-safe">
                                        AMAN
                                    </span>

                                @else

                                    <span class="status-badge status-warning">
                                        STOK MINIMUM
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="empty">

                                Tidak ada data stok.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =================================================
            TOTAL
        ================================================== --}}

        <div class="report-total">

            <div class="total-information">

                <span>
                    TOTAL JENIS BARANG
                </span>

                <strong>
                    {{ $totalItems }}
                </strong>

            </div>


            <div class="printed-information">

                Dicetak oleh
                <strong>
                    {{ auth()->user()->name }}
                </strong>

            </div>

        </div>

    </div>


    {{-- =====================================================
        KETERANGAN
    ====================================================== --}}

    <div class="report-note print-only">

        <strong>Keterangan:</strong>

        <div class="legend">

            <span>
                <b class="legend-dot safe"></b>
                Aman — stok berada di atas batas minimum.
            </span>

            <span>
                <b class="legend-dot warning"></b>
                Stok Minimum — perlu dilakukan pengecekan/pengadaan.
            </span>

        </div>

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


            {{-- ADMIN --}}

            <div class="signature-box">

                <div class="signature-label">
                    Dibuat oleh,
                </div>

                <div class="signature-role">
                    Admin / Petugas Gudang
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

        <span>
            PT BESRA UTAMA SINARAN
        </span>

        <span>
            Laporan Stok Persediaan
        </span>

        <span>
            Dicetak {{ now()->format('d/m/Y H:i') }}
        </span>

    </div>

</div>


{{-- =========================================================
    CSS PROFESIONAL A4
========================================================= --}}

<style>

/* =========================================================
   DEFAULT
========================================================= */

.print-only {
    display: none;
}

.stock-report {
    width: 100%;
}


/* =========================================================
   HEADER PERUSAHAAN
========================================================= */

.report-header {
    margin-bottom: 15px;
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
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-top: 4px;
}

.header-line {
    border-top: 2px solid #222;
    border-bottom: 1px solid #222;
    height: 6px;
    margin-top: 9px;
}

.report-title {
    text-align: center;
    margin: 13px 0;
}

.report-title h1 {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: .7px;
}

.report-title p {
    margin: 4px 0 0;
    font-size: 10px;
}


/* =========================================================
   INFORMASI LAPORAN
========================================================= */

.report-information {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 7px;
}

.information-item {
    border: 1px solid #c9c9c9;
    padding: 7px 9px;
}

.information-item span {
    display: block;
    font-size: 7.5px;
    color: #666;
    font-weight: 700;
    letter-spacing: .5px;
    margin-bottom: 3px;
}

.information-item strong {
    font-size: 9.5px;
}


/* =========================================================
   RINGKASAN
========================================================= */

.summary-section {
    border: 1px solid #bdbdbd;
    margin-bottom: 11px;
}

.summary-heading {
    background: #eeeeee;
    border-bottom: 1px solid #c5c5c5;
    padding: 6px 9px;
    font-size: 8.5px;
    font-weight: 800;
    letter-spacing: .7px;
}

.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
}

.summary-item {
    padding: 7px 9px;
    border-right: 1px solid #ddd;
}

.summary-item:last-child {
    border-right: none;
}

.summary-item span {
    display: block;
    font-size: 7.5px;
    color: #666;
    margin-bottom: 2px;
}

.summary-item strong {
    font-size: 12px;
}


/* =========================================================
   TABEL
========================================================= */

.stock-card {
    border: none;
    box-shadow: none;
}

.stock-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.stock-table thead th {
    background: #eeeeee;
    border: 1px solid #999;
    padding: 7px 5px;
    font-size: 8.5px;
    font-weight: 800;
    letter-spacing: .3px;
    vertical-align: middle;
}

.stock-table tbody td {
    border: 1px solid #c8c8c8;
    padding: 6px 5px;
    font-size: 9px;
    vertical-align: middle;
    line-height: 1.3;
}

.stock-table tbody tr:nth-child(even) {
    background: #fafafa;
}

.stock-table tbody tr {
    page-break-inside: avoid;
    break-inside: avoid;
}


/* =========================================================
   UKURAN KOLOM
========================================================= */

.col-no {
    width: 6%;
    text-align: center !important;
}

.col-code {
    width: 13%;
}

.col-name {
    width: 23%;
}

.col-category {
    width: 16%;
}

.col-unit {
    width: 9%;
    text-align: center !important;
}

.col-stock {
    width: 10%;
}

.col-min {
    width: 10%;
}

.col-status {
    width: 13%;
}


/* =========================================================
   DATA BARANG
========================================================= */

.no-cell {
    font-weight: 700;
}

.item-code {
    font-size: 8.5px;
}

.item-name {
    font-size: 9px;
}

.text-center {
    text-align: center !important;
}

.text-right {
    text-align: right !important;
}


/* =========================================================
   STOK
========================================================= */

.stock-value {
    font-size: 10px;
}

.stock-safe {
    font-weight: 800;
}

.stock-warning {
    font-weight: 800;
}


/* =========================================================
   STATUS
========================================================= */

.status-badge {
    display: inline-block;
    padding: 3px 6px;
    border: 1px solid #888;
    font-size: 7px;
    font-weight: 800;
    letter-spacing: .2px;
    text-align: center;
}

.status-safe {
    background: #eeeeee;
}

.status-warning {
    background: #dddddd;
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
    padding: 8px 9px;
}

.total-information {
    display: flex;
    align-items: center;
    gap: 8px;
}

.total-information span {
    font-size: 8px;
    font-weight: 700;
    color: #555;
}

.total-information strong {
    font-size: 13px;
}

.printed-information {
    font-size: 8px;
    color: #555;
}

.printed-information strong {
    color: #111;
}


/* =========================================================
   KETERANGAN
========================================================= */

.report-note {
    margin-top: 10px;
    padding: 7px 9px;
    border-left: 3px solid #555;
    background: #f7f7f7;
    font-size: 8px;
}

.legend {
    display: flex;
    gap: 20px;
    margin-top: 4px;
}

.legend > span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.legend-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border: 1px solid #555;
}

.legend-dot.safe {
    background: #eee;
}

.legend-dot.warning {
    background: #ccc;
}


/* =========================================================
   TANDA TANGAN
========================================================= */

.signature-section {
    margin-top: 32px;
    page-break-inside: avoid !important;
    break-inside: avoid !important;
}

.signature-date {
    text-align: right;
    font-size: 9px;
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
    height: 65px;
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
    margin-top: 22px;
    padding-top: 5px;
    font-size: 7px;
    color: #666;
}


/* =========================================================
   PRINT A4
========================================================= */

@media print {

    @page {
        size: A4 portrait;
        margin: 12mm 11mm 13mm 11mm;
    }


    .no-print {
        display: none !important;
    }


    .print-only {
        display: block !important;
    }


    body {
        background: #fff !important;
        color: #111 !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: Arial, Helvetica, sans-serif !important;
    }


    .stock-report {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }


    .card {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }


    .table-wrap {
        overflow: visible !important;
    }


    /*
     * Header tabel otomatis muncul
     * pada halaman berikutnya.
     */

    .stock-table thead {
        display: table-header-group;
    }


    /*
     * Hindari baris terpotong.
     */

    .stock-table tr {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    /*
     * Ringkasan tidak dipotong.
     */

    .summary-section {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    /*
     * Tanda tangan tidak dipotong.
     */

    .signature-section {
        display: block !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }


    .signature-grid {
        display: flex !important;
    }


    /*
     * Footer.
     */

    .report-footer {
        display: flex !important;
    }


    /*
     * Pastikan background header
     * tetap dicetak.
     */

    .stock-table thead th,
    .summary-heading {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        background: #eeeeee !important;
    }


    .stock-table tbody tr:nth-child(even) {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        background: #fafafa !important;
    }


    /*
     * Link tidak tampil sebagai URL.
     */

    a {
        color: inherit !important;
        text-decoration: none !important;
    }

}

</style>

@endsection

