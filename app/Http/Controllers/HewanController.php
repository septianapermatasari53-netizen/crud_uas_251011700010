<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HewanController extends Controller
{
    public function index(): View
    {
        return view('admin.hewans.index', [
            'hewans' => Hewan::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.hewans.form', [
            'hewan' => new Hewan,
            'action' => route('admin.hewans.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(true));
        $validated['gambar'] = $request->file('gambar')->store('hewan', 'public');

        Hewan::create($validated);

        return redirect()->route('admin.hewans.index')->with('status', 'Data hewan berhasil ditambahkan.');
    }

    public function show(Hewan $hewan): View
    {
        return view('admin.hewans.show', compact('hewan'));
    }

    public function edit(Hewan $hewan): View
    {
        return view('admin.hewans.form', [
            'hewan' => $hewan,
            'action' => route('admin.hewans.update', $hewan),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, Hewan $hewan): RedirectResponse
    {
        $validated = $request->validate($this->rules(false));

        if ($request->hasFile('gambar')) {
            if ($hewan->gambar) {
                Storage::disk('public')->delete($hewan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('hewan', 'public');
        } else {
            unset($validated['gambar']);
        }

        $hewan->update($validated);

        return redirect()->route('admin.hewans.index')->with('status', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan): RedirectResponse
    {
        if ($hewan->gambar) {
            Storage::disk('public')->delete($hewan->gambar);
        }
        $hewan->delete();

        return redirect()->route('admin.hewans.index')->with('status', 'Data hewan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $hewans = Hewan::orderBy('nama_hewan')->get();

        return Pdf::loadView('admin.hewans.pdf', compact('hewans'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-data-hewan.pdf');
    }

    private function rules(bool $imageRequired): array
    {
        return [
            'nama_hewan' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:60'],
            'usia' => ['required', 'integer', 'min:0', 'max:100'],
            'pemilik' => ['required', 'string', 'max:100'],
            'ras_spesies' => ['required', 'string', 'max:100'],
            'gambar' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
