<?php

namespace App\Http\Controllers;

use App\Http\Requests\MuridStoreRequest;
use App\Http\Requests\MuridUpdateRequest;
use App\Models\Murid;
use App\Models\Rayon;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Ngatur CRUD murid: nampilin daftar, nambah, ngedit, sama ngehapus data.
class MuridController extends Controller
{
    public function index(): View
    {
        $murids = Murid::with(['rombel', 'rayon'])->latest()->paginate(5);
        $rombels = Rombel::orderBy('rombel')->get();
        $rayons = Rayon::orderBy('rayon')->get();

        return view('murids.index', compact('murids', 'rombels', 'rayons'));
    }

    public function create(): View
    {
        $rombels = Rombel::orderBy('rombel')->get();
        $rayons = Rayon::orderBy('rayon')->get();

        return view('murids.create', compact('rombels', 'rayons'));
    }

    public function store(MuridStoreRequest $request): RedirectResponse
    {
        Murid::create($request->validated());

        return redirect()->route('home')->with('success', 'Data Murid berhasil ditambahkan.');
    }

    public function show(Murid $murid): View
    {
        return view('murids.show', compact('murid'));
    }

    public function edit(Murid $murid): View
    {
        $rombels = Rombel::orderBy('rombel')->get();
        $rayons = Rayon::orderBy('rayon')->get();

        return view('murids.edit', compact('murid', 'rombels', 'rayons'));
    }

    public function update(MuridUpdateRequest $request, Murid $murid): RedirectResponse
    {
        $murid->update($request->validated());

        return redirect()->route('home')->with('success', 'Data Murid berhasil diperbarui.');
    }

    public function destroy(Murid $murid): RedirectResponse
    {
        $murid->delete();

        return redirect()->route('home')->with('success', 'Data Murid berhasil dihapus.');
    }
}
