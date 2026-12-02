<?php

namespace App\Http\Controllers;

use App\Http\Requests\RombelStoreRequest;
use App\Http\Requests\RombelUpdateRequest;
use App\Models\Rombel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Ngatur CRUD rombel; rombel yang masih dipakai murid nggak boleh dihapus.
class RombelController extends Controller
{
    private const PER_PAGE = 5;

    public function index(): View
    {
        $rombels = Rombel::withCount('murids')->orderBy('id')->paginate(self::PER_PAGE);

        return view('rombels.index', compact('rombels'));
    }

    public function create(): View
    {
        return view('rombels.create');
    }

    public function store(RombelStoreRequest $request): RedirectResponse
    {
        Rombel::create($request->validated());

        $lastPage = max(1, (int) ceil(Rombel::count() / self::PER_PAGE));

        return redirect()->route('rombels.index', ['page' => $lastPage])
            ->with('success', 'Data Rombel berhasil ditambahkan.');
    }

    public function show(Rombel $rombel): View
    {
        return view('rombels.show', compact('rombel'));
    }

    public function edit(Rombel $rombel): View
    {
        return view('rombels.edit', compact('rombel'));
    }

    public function update(RombelUpdateRequest $request, Rombel $rombel): RedirectResponse
    {
        $rombel->update($request->validated());

        return redirect()->route('rombels.index')->with('success', 'Data Rombel berhasil diperbarui.');
    }

    public function destroy(Rombel $rombel): RedirectResponse
    {
        $jumlahMurid = $rombel->murids()->count();

        if ($jumlahMurid > 0) {
            return redirect()->route('rombels.index')
                ->with('error', "Rombel \"{$rombel->rombel}\" tidak bisa dihapus karena masih dipakai oleh {$jumlahMurid} murid.");
        }

        $rombel->delete();

        return redirect()->route('rombels.index')->with('success', 'Data Rombel berhasil dihapus.');
    }
}
