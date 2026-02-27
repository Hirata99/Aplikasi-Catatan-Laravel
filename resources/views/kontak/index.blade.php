@extends('layouts.app')

@section('title', 'Daftar Kontak')

@section('content')
<div class="row justify-content-between mb-3">
    <div class="col">
        <h2>Daftar kontak</h2>
    </div>
    <div class="col-auto">
        <a href="{{ route('kontak.create') }}" class="btn btn-success">+ Tambah Baru</a>
    </div>
    
</div>

@if($kontak->count() > 0)
<div class="row">
    @foreach($kontak as $item)
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                {{ $item->nama }}
                <small class="text-muted float-end">{{ $item-> email }}</small>
            </div>
            <div class="card-body">
                <p class="card-text">{{ Str::limit($item->pesan, 100) }}</p>
                <a href="/kontak/{{ $item->id }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                <a href="/kontak/{{ $item->id }}/edit" class="btn btn-sm btn-outline-warning">Edit</a>
                <form action="/kontak/{{ $item->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </div>
            @if($item->lampiran)
            <small class="text-muted">📎 Ada lampiran</small>
            @endif
        </div>
    </div>
    @endforeach
</div>
@else


<div class="alert alert-info">
    Belum ada kontak. <a href="{{ route('kontak.create') }}">Buat kontak pertama!</a>
</div>
@endif
@endsection