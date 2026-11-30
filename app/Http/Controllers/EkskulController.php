<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function index()
    {
        $ekskuls = Ekskul::latest()->get();
        return view('listekskul', compact('ekskuls'));
    }

    public function show($id)
    {
        $ekskul = Ekskul::findOrFail($id);
        return view('eskuL_detail', compact('ekskul'));
    }
    
    public function create()
    {
        return view('createekskul');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'pembina'     => 'nullable|string|max:255',
            'deskripsi'   => 'nullable|string',
            'hari'        => 'nullable|string|max:255',
            'foto'        => 'nullable|image|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ekskul', 'public');
        }

        Ekskul::create($data);

        return redirect()->route('listekskul')->with('success', 'Ekskul berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $ekskul = Ekskul::findOrFail($id);
        return view('editekskul', compact('ekskul'));
    }

    public function update(Request $request, $id)
    {
        $ekskul = Ekskul::findOrFail($id);

        $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'pembina'     => 'nullable|string|max:255',
            'deskripsi'   => 'nullable|string',
            'hari'        => 'nullable|string|max:255',
            'foto'        => 'nullable|image|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ekskul', 'public');
        }

        $ekskul->update($data);

        return redirect()->route('listekskul')->with('success', 'Ekskul berhasil diupdate.');
    }

    public function destroy($id)
    {
        $ekskul = Ekskul::findOrFail($id);
        $ekskul->delete();

        return redirect()->route('listekskul')->with('success', 'Ekskul berhasil dihapus.');
    }
}