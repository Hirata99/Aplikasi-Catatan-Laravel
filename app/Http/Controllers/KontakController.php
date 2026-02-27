<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;
use Illuminate\Support\Facades\Storage;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::where('id', auth()->id())->get();
        return view('kontak.index', compact('kontak'));
    }

    public function create()
    {
        return view('kontak.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email',
            'pesan' => 'required',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf,txt|max:2048'
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi catatan tidak boleh kosong.',
            'lampiran.file' => 'Lampiran harus berupa file yang valid.'
        ]);

        $data = $request->only(['judul', 'isi']);
        $data['id'] = auth()->id();

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/lampiran', $filename);
            $data['lampiran'] = $filename;
        }
        Kontak::create($request->only(['nama', 'email', 'pesan', 'lampiran']));
        return redirect('/kontak')->with('sukses', 'Kontak berhasil disimpan!');
    }

    public function show($id)
    {
        $kontak = Kontak::findOrFail($id);
        return view('kontak.show', compact('kontak'));
    }

    public function edit($id)
    {
        $kontak = Kontak::findOrFail($id);
        return view('kontak.edit', compact('kontak'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email',
            'pesan' => 'required',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf,txt|max:2048'
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi catatan tidak boleh kosong.',
            'lampiran.file' => 'Lampiran harus berupa file yang valid.'
        ]);

        $kontak = Kontak::findOrFail($id);
        $data = $request->only(['judul', 'isi']);

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/lampiran', $filename);
            $data['lampiran'] = $filename;
        }
        $kontak->update($data);
        return redirect('/kontak')->with('sukses', 'Kontak berhasil diupdate!');
    }

    public function destroy($id)
    {
        $kontak = Kontak::findOrFail($id);
        
        // Hapus file lampiran jika ada
        if ($kontak->lampiran) {
            Storage::delete('public/lampiran/' . $kontak->lampiran);
        }
        
        $kontak->delete();
        return redirect('/kontak')->with('sukses', 'Kontak berhasil dihapus.');
    }
}
