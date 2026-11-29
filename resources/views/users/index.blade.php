@extends('layouts.app')
@section('title','Pengguna')
@section('content')
<div class="page-head"><div><h1 class="page-title">Pengguna dan Hak Akses</h1><p class="page-subtitle">Kelola administrator, petugas gudang, dan pimpinan.</p></div><a class="btn btn-primary" href="{{ route('users.create') }}">+ Tambah Pengguna</a></div>
<div class="card"><div class="card-head"><form class="filters"><div class="form-group"><label class="label">Pencarian</label><input class="input" name="search" value="{{ request('search') }}" placeholder="Nama atau email..."></div><button class="btn btn-secondary">Cari</button></form><span class="muted">{{ $page->total }} pengguna</span></div>
<div class="table-wrap"><table class="table"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th class="text-right">Aksi</th></tr></thead><tbody>
@forelse($page->data as $row)<tr><td><strong>{{ $row['name'] }}</strong></td><td>{{ $row['email'] }}</td><td><span class="badge badge-blue">{{ ucfirst($row['role']) }}</span></td><td>@if($row['is_active'])<span class="badge badge-green">Aktif</span>@else<span class="badge badge-red">Nonaktif</span>@endif</td><td><div class="actions"><a class="btn btn-secondary btn-sm" href="{{ route('users.edit',$row['id']) }}">Ubah</a><form method="post" action="{{ route('users.destroy',$row['id']) }}" data-confirm="Hapus pengguna ini?">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form></div></td></tr>
@empty<tr><td colspan="5" class="empty">Belum ada pengguna.</td></tr>@endforelse
</tbody></table></div><div class="pagination"><span>Halaman {{ $page->currentPage }} dari {{ $page->lastPage }}</span><div class="actions">@if($page->previousUrl)<a class="btn btn-secondary btn-sm" href="{{ $page->previousUrl }}">← Sebelumnya</a>@endif @if($page->nextUrl)<a class="btn btn-secondary btn-sm" href="{{ $page->nextUrl }}">Berikutnya →</a>@endif</div></div></div>
@endsection
