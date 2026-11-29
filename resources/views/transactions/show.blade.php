@extends('layouts.app')

@php
    $label = $type === 'incoming' ? 'Barang Masuk' : 'Barang Keluar';
@endphp

@section('title', 'Detail '.$label)

@section('content')

{{-- =========================================================
     HEADER HALAMAN - TIDAK IKUT CETAK
========================================================= --}}
<div class="page-head no-print">

    <div>
        <h1 class="page-title">
            Detail {{ $label }}
        </h1>

        <p class="page-subtitle">
            {{ $transaction['number'] }}
        </p>
    </div>

    <div class="actions">

        <button
            type="button"
            class="btn btn-primary"
            onclick="window.print()"
        >
            Cetak / Simpan PDF
        </button>

        <a
            class="btn btn-secondary"
            href="{{ route('transactions.index', $type) }}"
        >
            ← Kembali
        </a>

    </div>

</div>


{{-- =========================================================
     DOKUMEN BUKTI TRANSAKSI
========================================================= --}}
<div class="transaction-proof">

    {{-- HEADER DOKUMEN --}}
    <div class="proof-header">

        <div class="proof-company">

            <div class="proof-logo">
                <img
                    src="{{ asset('images/logo-company.png') }}"
                    alt="Logo PT Besra Utama Sinaran"
                >
            </div>

            <div>
                <h1>
                    PT BESRA UTAMA SINARAN
                </h1>

                <p>
                    Sistem Informasi Inventory Gudang
                </p>
            </div>

        </div>

        <div class="proof-document-title">

            <h2>
                BUKTI {{ strtoupper($label) }}
            </h2>

            <div class="proof-number">
                Nomor:
                <strong>
                    {{ $transaction['number'] }}
                </strong>
            </div>

        </div>

    </div>


    {{-- INFORMASI TRANSAKSI --}}
    <div class="proof-info">

        <table>

            <tr>
                <td class="proof-info-label">
                    Tanggal
                </td>

                <td class="proof-colon">:</td>

                <td>
                    {{ $transaction['date'] }}
                </td>
            </tr>

            <tr>
                <td class="proof-info-label">
                    {{ $type === 'incoming' ? 'Pemasok' : 'Tujuan' }}
                </td>

                <td class="proof-colon">:</td>

                <td>
                    {{ $transaction['partner'] }}
                </td>
            </tr>

            <tr>
                <td class="proof-info-label">
                    Petugas
                </td>

                <td class="proof-colon">:</td>

                <td>
                    {{ $transaction['user'] }}
                </td>
            </tr>

        </table>

    </div>


    {{-- TABEL BARANG --}}
    <div class="proof-table-wrapper">

        <table class="proof-table">

            <thead>

                <tr>
                    <th style="width:55px">
                        No.
                    </th>

                    <th style="width:130px">
                        Kode
                    </th>

                    <th>
                        Nama Barang
                    </th>

                    <th style="width:110px" class="text-right">
                        Jumlah
                    </th>

                    <th style="width:110px">
                        Satuan
                    </th>
                </tr>

            </thead>

            <tbody>

                @foreach($transaction['details'] as $i => $r)

                    <tr>

                        <td class="text-center">
                            {{ $i + 1 }}
                        </td>

                        <td>
                            {{ $r['code'] }}
                        </td>

                        <td>
                            {{ $r['name'] }}
                        </td>

                        <td class="text-right">
                            {{ $r['quantity'] }}
                        </td>

                        <td>
                            {{ $r['unit'] }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>


    {{-- KETERANGAN --}}
    <div class="proof-note">

        <div class="proof-note-title">
            Keterangan:
        </div>

        <div class="proof-note-content">
            {{ $transaction['note'] ?: '-' }}
        </div>

    </div>


    {{-- =====================================================
         TANDA TANGAN
    ====================================================== --}}
    <div class="proof-signatures">

        <div class="proof-signature">

            <div class="proof-signature-title">
                {{ $type === 'incoming' ? 'Pemasok / Pengirim' : 'Penerima' }}
            </div>

            <div class="proof-signature-space"></div>

            <div class="proof-signature-name">
                ( __________________________ )
            </div>

        </div>


        <div class="proof-signature">

            <div class="proof-signature-title">
                Petugas Gudang
            </div>

            <div class="proof-signature-space"></div>

            <div class="proof-signature-name">
                ( {{ $transaction['user'] }} )
            </div>

        </div>

    </div>


    {{-- FOOTER DOKUMEN --}}
    <div class="proof-footer">

        <span>
            Dokumen transaksi inventory
        </span>

        <span>
            PT Besra Utama Sinaran
        </span>

    </div>

</div>

@endsection