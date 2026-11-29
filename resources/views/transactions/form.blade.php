@extends('layouts.app')
@php($label=$type==='incoming'?'Barang Masuk':'Barang Keluar')
@section('title','Catat '.$label)
@section('content')
<div class="page-head"><div><h1 class="page-title">Catat {{ $label }}</h1><p class="page-subtitle">Nomor transaksi dibuat otomatis setelah data disimpan.</p></div><a class="btn btn-secondary" href="{{ route('transactions.index',$type) }}">← Kembali</a></div>
<form method="post" action="{{ route('transactions.store',$type) }}" data-loading id="transaction-form">@csrf
<div class="card"><div class="card-body"><div class="form-grid">
<div class="form-group"><label class="label required">Tanggal</label><input class="input" type="date" name="date" value="{{ old('date',date('Y-m-d')) }}" required></div>
@if($type==='incoming')<div class="form-group"><label class="label required">Pemasok</label><select class="select" name="supplier_id" required><option value="">Pilih pemasok</option>@foreach($suppliers as $s)<option value="{{ $s['id'] }}" @selected(old('supplier_id')==$s['id'])>{{ $s['code'] }} — {{ $s['name'] }}</option>@endforeach</select></div>
@else<div class="form-group"><label class="label required">Tujuan/Penerima</label><input class="input" name="destination" value="{{ old('destination') }}" required placeholder="Contoh: Divisi Operasional"></div>@endif
<div class="form-group full"><label class="label">Keterangan</label><textarea class="textarea" name="note">{{ old('note') }}</textarea></div></div>
<div class="card-head" style="padding-left:0;padding-right:0"><h2 class="card-title">Detail Barang</h2><button class="btn btn-secondary btn-sm" type="button" id="add-row">+ Tambah Baris</button></div>
<div id="transaction-rows"></div><div class="help">Barang yang sama tidak boleh dimasukkan lebih dari satu kali. Kuantitas harus lebih dari nol.</div>
</div><div class="card-head" style="justify-content:flex-end"><a class="btn btn-secondary" href="{{ route('transactions.index',$type) }}">Batal</a><button class="btn btn-primary" type="submit">Simpan Transaksi</button></div></div></form>
<template id="row-template"><div class="transaction-row">
<select class="select item-select" data-name="item_id" required><option value="">Pilih barang</option>@foreach($items as $i)<option value="{{ $i['id'] }}" data-stock="{{ $i['stock'] }}">{{ $i['code'] }} — {{ $i['name'] }} (stok: {{ $i['stock'] }} {{ $i['unit'] }})</option>@endforeach</select>
<input class="input qty-input" data-name="quantity" type="number" min="1" required placeholder="Jumlah"><span class="stock-hint help">Pilih barang</span><button type="button" class="btn btn-danger btn-sm remove-row">×</button>
</div></template>
@endsection
@push('scripts')
<script>
(()=>{const wrap=document.getElementById('transaction-rows'),tpl=document.getElementById('row-template'),old=@json(old('items',[['item_id'=>'','quantity'=>'']]));
function renumber(){[...wrap.children].forEach((row,i)=>row.querySelectorAll('[data-name]').forEach(el=>el.name=`items[${i}][${el.dataset.name}]`))}
function add(data={}){const row=tpl.content.firstElementChild.cloneNode(true),sel=row.querySelector('.item-select'),qty=row.querySelector('.qty-input');sel.value=data.item_id||'';qty.value=data.quantity||'';row.querySelector('.stock-hint').textContent=sel.selectedOptions[0]?.dataset.stock?`Stok tersedia: ${sel.selectedOptions[0].dataset.stock}`:'Pilih barang';sel.addEventListener('change',()=>row.querySelector('.stock-hint').textContent=sel.selectedOptions[0]?.dataset.stock?`Stok tersedia: ${sel.selectedOptions[0].dataset.stock}`:'Pilih barang');row.querySelector('.remove-row').addEventListener('click',()=>{if(wrap.children.length>1){row.remove();renumber()}});wrap.append(row);renumber()}
old.forEach(add);document.getElementById('add-row').addEventListener('click',()=>add());})();
</script>
@endpush
