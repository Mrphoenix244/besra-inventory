@extends('layouts.app')
@php($label=$type==='incoming'?'Barang Masuk':'Barang Keluar')
@section('title',$label)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $label }}</h1><p class="page-subtitle">Riwayat transaksi {{ strtolower($label) }} dan pembaruan stok.</p></div>@if(auth()->user()->hasRole('admin','petugas'))<a class="btn btn-primary" href="{{ route('transactions.create',$type) }}">+ Catat {{ $label }}</a>@endif</div>
<div class="card"><div class="card-head"><form class="filters"><div class="form-group"><label class="label">Dari</label><input class="input" type="date" name="from" value="{{ $filters['from']??'' }}"></div><div class="form-group"><label class="label">Sampai</label><input class="input" type="date" name="to" value="{{ $filters['to']??'' }}"></div><div class="form-group"><label class="label">Nomor</label><input class="input" name="search" value="{{ $filters['search']??'' }}" placeholder="BM/BK-..."></div><button class="btn btn-secondary">Filter</button><a class="btn btn-secondary" href="{{ route('transactions.index',$type) }}">Reset</a></form></div>
<div class="table-wrap"><table class="table"><thead><tr><th>Nomor</th><th>Tanggal</th><th>{{ $type==='incoming'?'Pemasok':'Tujuan' }}</th><th>Jumlah Jenis</th><th>Petugas</th><th class="text-right">Aksi</th></tr></thead><tbody>
@forelse($page->data as $row)<tr><td><strong>{{ $row['number'] }}</strong></td><td>{{ $row['date'] }}</td><td>{{ $row['partner'] }}</td><td>{{ $row['details_count'] }} barang</td><td>{{ $row['user'] }}</td><td class="text-right"><a class="btn btn-secondary btn-sm" href="{{ route('transactions.show',[$type,$row['id']]) }}">Detail</a></td></tr>
@empty<tr><td colspan="6" class="empty">Belum ada transaksi {{ strtolower($label) }}.</td></tr>@endforelse
</tbody></table></div><div class="pagination"><span>Halaman {{ $page->currentPage }} dari {{ $page->lastPage }}</span><div class="actions">@if($page->previousUrl)<a class="btn btn-secondary btn-sm" href="{{ $page->previousUrl }}">← Sebelumnya</a>@endif @if($page->nextUrl)<a class="btn btn-secondary btn-sm" href="{{ $page->nextUrl }}">Berikutnya →</a>@endif</div></div></div>
@endsection
