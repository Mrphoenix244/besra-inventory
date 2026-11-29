@extends('layouts.app')
@section('title',isset($record['id'])?'Ubah Pengguna':'Tambah Pengguna')
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ isset($record['id'])?'Ubah':'Tambah' }} Pengguna</h1><p class="page-subtitle">Atur identitas, peran, dan status akun.</p></div><a class="btn btn-secondary" href="{{ route('users.index') }}">← Kembali</a></div>
<form method="post" action="{{ isset($record['id'])?route('users.update',$record['id']):route('users.store') }}" data-loading>@csrf @if(isset($record['id']))@method('put')@endif
<div class="card"><div class="card-body"><div class="form-grid">
<div class="form-group"><label class="label required">Nama</label><input class="input" name="name" required value="{{ old('name',$record['name']??'') }}"></div>
<div class="form-group"><label class="label required">Email</label><input class="input" type="email" name="email" required value="{{ old('email',$record['email']??'') }}"></div>
<div class="form-group"><label class="label {{ isset($record['id'])?'':'required' }}">Kata Sandi</label><input class="input" type="password" name="password" {{ isset($record['id'])?'':'required' }}><div class="help">{{ isset($record['id'])?'Kosongkan jika tidak diubah.':'Minimal 8 karakter.' }}</div></div>
<div class="form-group"><label class="label {{ isset($record['id'])?'':'required' }}">Konfirmasi Kata Sandi</label><input class="input" type="password" name="password_confirmation" {{ isset($record['id'])?'':'required' }}></div>
<div class="form-group"><label class="label required">Peran</label><select class="select" name="role" required>@foreach(['admin'=>'Administrator','petugas'=>'Petugas Gudang','pimpinan'=>'Pimpinan'] as $k=>$v)<option value="{{ $k }}" @selected(old('role',$record['role']??'petugas')===$k)>{{ $v }}</option>@endforeach</select></div>
<div class="form-group"><label class="label required">Status</label><select class="select" name="is_active" required><option value="1" @selected(old('is_active',$record['is_active']??1)==1)>Aktif</option><option value="0" @selected(old('is_active',$record['is_active']??1)==0)>Nonaktif</option></select></div>
</div></div><div class="card-head" style="justify-content:flex-end"><a class="btn btn-secondary" href="{{ route('users.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan Pengguna</button></div></div></form>
@endsection
