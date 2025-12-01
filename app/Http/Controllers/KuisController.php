<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use Illuminate\Http\Request;

class KuisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $challenges = Challenge::latest()->get();
        return view('guru.kuis.index', compact('challenges'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('guru.kuis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string',
            'poin' => 'required|integer',
            'progress' => 'nullable|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = $request->hasFile('gambar') 
            ? $request->file('gambar')->store('challenges', 'public')
            : null;

        Challenge::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'poin' => $request->poin,
            'progress' => $request->progress ?? 0,
            'gambar' => $path
        ]);

        return redirect()->route('guru.kuis.index')->with('success', 'Challenge berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('guru.kuis.show', compact('challenge'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('guru.kuis.edit', compact('challenge'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string',
            'poin' => 'required|integer',
            'progress' => 'nullable|integer',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($challenge->gambar) Storage::disk('public')->delete($challenge->gambar);
            $path = $request->file('gambar')->store('challenges', 'public');
            $challenge->gambar = $path;
        }

        $challenge->update($request->only(['judul','deskripsi','kategori','poin','progress','gambar']));

        return redirect()->route('guru.kuis.index')->with('success', 'Challenge berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if ($challenge->gambar) Storage::disk('public')->delete($challenge->gambar);
        $challenge->delete();
        return back()->with('success', 'Challenge berhasil dihapus!');
    }
}
