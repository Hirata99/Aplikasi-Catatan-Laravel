@extends('layouts.app')

@section('title', $catatan->judul)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>{{ $catatan->judul }}</span>
                <div>
                    <small class="text-muted d-block">{{ $catatan->created_at->isoFormat('dddd, D MMMM Y [pukul] HH:mm') }}</small>
                    <small class="text-success">{{ $catatan->user->name }}</small>
                </div>
            </div>

            <div class="card-body">
                <p class="card-text">{!! nl2br(e($catatan->isi)) !!}</p>
            </div>
            @if($catatan->lampiran)
            <hr>
                <span class="badge bg-info">Ada lampiran</span>

            @php
                $ext = pathinfo($catatan->lampiran, PATHINFO_EXTENSION);
            @endphp

            @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                <img src="{{ asset('storage/public/lampiran/' . $catatan->lampiran) }}" alt="Lampiran" class="img-fluid mt-2" style="max-height:300px;">
            
            @else
            <a href="{{ asset('storage/public/lampiran/' . $catatan->lampiran) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">
                📎 Lihat Lampiran    </a>
            @endif

            @endif<div class="card-footer text-end">
                <a href="/catatan" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="/catatan/{{ $catatan->id }}/edit" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>

                @if($catatan->is_archived)
                    <form action="/catatan/{{ $catatan->id }}/unarchive" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success"><i class="fas fa-undo"></i> Pulihkan</button>
                    </form>
                @else
                    <form action="/catatan/{{ $catatan->id }}/archive" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary" onclick="return confirm('Arsipkan catatan ini?')">
                            <i class="fas fa-archive"></i> Arsipkan
                        </button>
                    </form>
                @endif

                <form action="/catatan/{{ $catatan->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus catatan ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection