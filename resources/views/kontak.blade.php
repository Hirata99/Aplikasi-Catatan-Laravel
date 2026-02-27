@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="card">
    <div class="card-header">Tentang Kami</div>
    <div class="card-body">
        <p>Ini adalah halaman tentang aplikasi latihan Laravel.</p>
        <p>Email: {{ $kontak['email']}}</p>
        <p>telepon: {{ $kontak['telepon']}}</p>
        <a href="/" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
