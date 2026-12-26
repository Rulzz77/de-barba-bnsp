@extends('layouts.app')
@section('title', 'Kelola Barber')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><p class="text-gold small mb-1">DATA MASTER</p><h1 class="h3 mb-0">Barber</h1></div><a class="btn btn-gold" href="{{ route('admin.barbers.create') }}">+ Tambah</a></div>
<div class="panel p-3 p-md-4"><div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Telepon</th><th>Status</th><th></th></tr></thead><tbody>@forelse($barbers as $barber)<tr><td>{{ $barber->name }}</td><td>{{ $barber->phone ?: '-' }}</td><td>{{ $barber->is_active ? 'Aktif' : 'Nonaktif' }}</td><td><div class="d-flex gap-2"><a class="btn btn-sm btn-outline-gold" href="{{ route('admin.barbers.edit',$barber) }}">Ubah</a><form method="POST" action="{{ route('admin.barbers.destroy',$barber) }}" onsubmit="return confirm('Hapus barber ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4" class="muted text-center">Belum ada barber.</td></tr>@endforelse</tbody></table></div>{{ $barbers->links() }}</div>
@endsection
