<?php

namespace App\Http\Controllers;

use App\Http\Requests\RayonStoreRequest;
use App\Http\Requests\RayonUpdateRequest;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Ngatur CRUD rayon; rayon yang masih dipakai murid nggak boleh dihapus.
class RayonController extends Controller
{
    private const PER_PAGE = 5;

    public function index(): View
    {
        $rayons = Rayon::withCount('murids')->orderBy('id')->paginate(self::PER_PAGE);

        return view('rayons.index', compact('rayons'));
    }

    public function create(): View
    {
        return view('rayons.create');
    }

    public function store(RayonStoreRequest $request): RedirectResponse
    {
        Rayon::create($request->validated());

        $lastPage = max(1, (int) ceil(Rayon::count() / self::PER_PAGE));

        return redirect()->route('rayons.index', ['page' => $lastPage])
            ->with('success', 'Data Rayon berhasil ditambahkan.');
    }

    public function show(Rayon $rayon): View
    {
        return view('rayons.show', compact('rayon'));
    }

    public function edit(Rayon $rayon): View
    {
        return view('rayons.edit', compact('rayon'));
    }

    public function update(RayonUpdateRequest $request, Rayon $rayon): RedirectResponse
    {
        $rayon->update($request->validated());

        return redirect()->route('rayons.index')->with('success', 'Data Rayon berhasil diperbarui.');
    }

    public function destroy(Rayon $rayon): RedirectResponse
    {
        $jumlahMurid = $rayon->murids()->count();

        if ($jumlahMurid > 0) {
            return redirect()->route('rayons.index')
                ->with('error', "Rayon \"{$rayon->rayon}\" tidak bisa dihapus karena masih dipakai oleh {$jumlahMurid} murid.");
        }

        $rayon->delete();

        return redirect()->route('rayons.index')->with('success', 'Data Rayon berhasil dihapus.');
    }
}
