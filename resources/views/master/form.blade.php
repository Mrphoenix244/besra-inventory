@extends('layouts.app')
@section('title',(isset($record['id'])?'Ubah ':'Tambah ').$meta['singular'])
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ isset($record['id'])?'Ubah':'Tambah' }} {{ $meta['singular'] }}</h1><p class="page-subtitle">Lengkapi data di bawah ini.</p></div><a class="btn btn-secondary" href="{{ route('master.index',$resource) }}">← Kembali</a></div>
<form method="post" action="{{ isset($record['id'])?route('master.update',[$resource,$record['id']]):route('master.store',$resource) }}" data-loading>@csrf @if(isset($record['id']))@method('put')@endif
<div class="card"><div class="card-body"><div class="form-grid">
@if(in_array($resource,['items','suppliers']))<div class="form-group"><label class="label required">Kode</label><input class="input" name="code" value="{{ old('code',$record['code']??'') }}" maxlength="30" required placeholder="{{ $resource==='items'?'BRG-001':'SUP-001' }}"></div>@endif
<div class="form-group"><label class="label required">Nama</label><input class="input" name="name" value="{{ old('name',$record['name']??'') }}" required></div>
@if($resource==='units')<div class="form-group"><label class="label required">Simbol</label><input class="input" name="symbol" value="{{ old('symbol',$record['symbol']??'') }}" required placeholder="pcs"></div>@endif
@if($resource==='items')
<div class="form-group"><label class="label required">Kategori</label><select class="select" name="category_id" required><option value="">Pilih kategori</option>@foreach($options['categories'] as $o)<option value="{{ $o['id'] }}" @selected(old('category_id',$record['category_id']??'')==$o['id'])>{{ $o['name'] }}</option>@endforeach</select></div>
<div class="form-group"><label class="label required">Satuan</label><select class="select" name="unit_id" required><option value="">Pilih satuan</option>@foreach($options['units'] as $o)<option value="{{ $o['id'] }}" @selected(old('unit_id',$record['unit_id']??'')==$o['id'])>{{ $o['name'] }}</option>@endforeach</select></div>
<div class="form-group"><label class="label required">Stok Minimum</label><input class="input" type="number" name="minimum_stock" min="0" value="{{ old('minimum_stock',$record['minimum_stock']??0) }}" required><div class="help">Sistem menandai barang jika saldo kurang dari atau sama dengan nilai ini.</div></div>
<div class="form-group"><label class="label required">Status</label><select class="select" name="is_active" required><option value="1" @selected(old('is_active',$record['is_active']??1)==1)>Aktif</option><option value="0" @selected(old('is_active',$record['is_active']??1)==0)>Nonaktif</option></select></div>
@endif
@if($resource==='suppliers')<div class="form-group"><label class="label">Telepon</label><input class="input" name="phone" value="{{ old('phone',$record['phone']??'') }}"></div><div class="form-group full"><label class="label">Alamat</label><textarea class="textarea" name="address">{{ old('address',$record['address']??'') }}</textarea></div>@endif
@if(in_array($resource,['categories','items']))<div class="form-group full"><label class="label">Deskripsi</label><textarea class="textarea" name="description">{{ old('description',$record['description']??'') }}</textarea></div>@endif
</div></div><div class="card-head" style="justify-content:flex-end"><a class="btn btn-secondary" href="{{ route('master.index',$resource) }}">Batal</a><button class="btn btn-primary" type="submit">Simpan Data</button></div></div></form>
@endsection
