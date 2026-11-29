@extends('layouts.app')
@section('title',$meta['title'])
@section('content')
<div class="page-head"><div><h1 class="page-title">Data {{ $meta['title'] }}</h1><p class="page-subtitle">Kelola data {{ strtolower($meta['title']) }} yang digunakan dalam persediaan.</p></div><a class="btn btn-primary" href="{{ route('master.create',$resource) }}">+ Tambah {{ $meta['singular'] }}</a></div>
<div class="card"><div class="card-head"><form class="filters" method="get"><div class="form-group"><label class="label">Pencarian</label><input class="input" name="search" value="{{ request('search') }}" placeholder="Nama atau kode..."></div><button class="btn btn-secondary">Cari</button>@if(request('search'))<a class="btn btn-secondary" href="{{ route('master.index',$resource) }}">Reset</a>@endif</form><span class="muted">{{ $page->total }} data</span></div>
<div class="table-wrap"><table class="table"><thead><tr>
@if(in_array($resource,['items','suppliers']))<th>Kode</th>@endif<th>Nama</th>
@if($resource==='categories')<th>Deskripsi</th>@endif
@if($resource==='units')<th>Simbol</th>@endif
@if($resource==='suppliers')<th>Telepon</th><th>Alamat</th>@endif
@if($resource==='items')<th>Kategori</th><th>Satuan</th><th class="text-right">Stok</th><th class="text-right">Minimum</th><th>Status</th>@endif
<th class="text-right">Aksi</th></tr></thead><tbody>
@forelse($page->data as $row)<tr>
@if(in_array($resource,['items','suppliers']))<td><strong>{{ $row['code'] }}</strong></td>@endif<td>{{ $row['name'] }}</td>
@if($resource==='categories')<td>{{ $row['description'] ?: '—' }}</td>@endif
@if($resource==='units')<td>{{ $row['symbol'] }}</td>@endif
@if($resource==='suppliers')<td>{{ $row['phone'] ?: '—' }}</td><td>{{ $row['address'] ?: '—' }}</td>@endif
@if($resource==='items')<td>{{ $row['category'] }}</td><td>{{ $row['unit'] }}</td><td class="text-right"><strong>{{ $row['current_stock'] }}</strong></td><td class="text-right">{{ $row['minimum_stock'] }}</td><td>@if(!$row['is_active'])<span class="badge badge-red">Nonaktif</span>@elseif($row['current_stock'] <= $row['minimum_stock'])<span class="badge badge-amber">Stok Minimum</span>@else<span class="badge badge-green">Aktif</span>@endif</td>@endif
<td><div class="actions"><a class="btn btn-secondary btn-sm" href="{{ route('master.edit',[$resource,$row['id']]) }}">Ubah</a><form method="post" action="{{ route('master.destroy',[$resource,$row['id']]) }}" data-confirm="Hapus data ini? Data yang sudah digunakan tidak dapat dihapus.">@csrf @method('delete')<button class="btn btn-danger btn-sm">Hapus</button></form></div></td></tr>
@empty<tr><td class="empty" colspan="10">Belum ada data {{ strtolower($meta['title']) }}.</td></tr>@endforelse
</tbody></table></div>
<div class="pagination"><span>Halaman {{ $page->currentPage }} dari {{ $page->lastPage }}</span><div class="actions">@if($page->previousUrl)<a class="btn btn-secondary btn-sm" href="{{ $page->previousUrl }}">← Sebelumnya</a>@endif @if($page->nextUrl)<a class="btn btn-secondary btn-sm" href="{{ $page->nextUrl }}">Berikutnya →</a>@endif</div></div></div>
@endsection
