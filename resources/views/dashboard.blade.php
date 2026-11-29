@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="page-head"><div><h1 class="page-title">Dashboard Persediaan</h1><p class="page-subtitle">Ringkasan kondisi gudang dan aktivitas terbaru.</p></div>
@if(auth()->user()->hasRole('admin','petugas'))<div class="actions"><a class="btn btn-secondary" href="{{ route('transactions.create','incoming') }}">↓ Barang Masuk</a><a class="btn btn-primary" href="{{ route('transactions.create','outgoing') }}">↑ Barang Keluar</a></div>@endif</div>
<div class="grid grid-5">
@foreach([['Total Barang',$data['total_items'],'▣'],['Total Unit Stok',$data['total_stock'],'▦'],['Stok Minimum',$data['low_stock'],'!'],['Masuk Bulan Ini',$data['incoming_this_month'],'↓'],['Keluar Bulan Ini',$data['outgoing_this_month'],'↑']] as $s)
<div class="card"><div class="card-body stat"><div><div class="stat-label">{{ $s[0] }}</div><div class="stat-value">{{ number_format($s[1],0,',','.') }}</div></div><div class="stat-icon">{{ $s[2] }}</div></div></div>
@endforeach
</div>
<div class="grid grid-2" style="margin-top:18px">
<div class="card"><div class="card-head"><h2 class="card-title">Barang Mencapai Stok Minimum</h2><a class="btn btn-secondary btn-sm" href="{{ route('reports.stock',['low_stock'=>1]) }}">Lihat laporan</a></div><div class="table-wrap"><table class="table"><thead><tr><th>Kode</th><th>Barang</th><th class="text-right">Stok</th><th class="text-right">Minimum</th></tr></thead><tbody>
@forelse($data['low_stock_items'] as $r)<tr><td>{{ $r['code'] }}</td><td>{{ $r['name'] }}</td><td class="text-right"><span class="badge badge-red">{{ $r['stock'] }} {{ $r['unit'] }}</span></td><td class="text-right">{{ $r['minimum'] }}</td></tr>@empty<tr><td colspan="4" class="empty">Semua stok berada di atas batas minimum.</td></tr>@endforelse
</tbody></table></div></div>
<div class="card"><div class="card-head"><h2 class="card-title">Pergerakan Terbaru</h2><a class="btn btn-secondary btn-sm" href="{{ route('movements.index') }}">Lihat semua</a></div><div class="table-wrap"><table class="table"><thead><tr><th>Referensi</th><th>Barang</th><th>Mutasi</th><th class="text-right">Saldo</th></tr></thead><tbody>
@forelse($data['recent_movements'] as $r)<tr><td><strong>{{ $r['reference_number'] }}</strong><div class="help">{{ $r['occurred_at'] }}</div></td><td>{{ $r['item'] }}</td><td>@if($r['in']>0)<span class="badge badge-green">+{{ $r['in'] }}</span>@else<span class="badge badge-red">-{{ $r['out'] }}</span>@endif</td><td class="text-right">{{ $r['balance'] }}</td></tr>@empty<tr><td colspan="4" class="empty">Belum ada pergerakan stok.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
