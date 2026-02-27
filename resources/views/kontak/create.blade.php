@extends('layouts.app')

@section('title', 'Tambah Kontak')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Tambah kontak Baru</div>
            <div class="card-body">
                <form method="POST" action="/kontak" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">pesan</label>
                        <textarea name="pesan" id="pesan" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="lampiran" class="form-label">Lampiran (opsional)</label>
                        <input type="file" name="lampiran" id="lampiran" class="form-control">
                        <div class="form-text">Format: PDF, gambar, atau teks. Maks 2MB.</div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Simpan kontak</button>
                    </div>
                    <a href="/kontak" class="mt-2 d-block text-center">← Kembali ke Daftar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection