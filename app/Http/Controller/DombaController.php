<?php

namespace App\Http\Controllers;

use App\Models\Domba;
use Illuminate\Http\Request;

class DombaController extends Controller
{
    // Tampilkan semua data domba
    public function index()
    {
        $dombaList = Domba::with(['indukJantan', 'indukBetina'])
            ->where('status', 'aktif')
            ->latest()
            ->paginate(15);

        return view('domba.index', compact('dombaList'));
    }

    // Form tambah domba baru
    public function create()
    {
        $indukJantan = Domba::where('jenis_kelamin', 'jantan')->where('status', 'aktif')->get();
        $indukBetina = Domba::where('jenis_kelamin', 'betina')->where('status', 'aktif')->get();

        return view('domba.create', compact('indukJantan', 'indukBetina'));
    }

    // Simpan data domba baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_ear_tag'   => 'required|string|unique:domba',
            'nama'            => 'nullable|string|max:100',
            'jenis_kelamin'   => 'required|in:jantan,betina',
            'ras'             => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date|before:today',
            'berat_badan'     => 'required|numeric|min:0',
            'tinggi_badan'    => 'nullable|numeric|min:0',
            'induk_jantan_id' => 'nullable|exists:domba,id',
            'induk_betina_id' => 'nullable|exists:domba,id',
            'catatan_kesehatan' => 'nullable|string',
            'foto'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('domba', 'public');
        }

        Domba::create($validated);

        return redirect()->route('domba.index')->with('success', 'Data domba berhasil ditambahkan.');
    }

    // Detail domba
    public function show(Domba $domba)
    {
        $domba->load(['indukJantan', 'indukBetina', 'breedingJantan', 'breedingBetina']);
        return view('domba.show', compact('domba'));
    }

    // Form edit domba
    public function edit(Domba $domba)
    {
        $indukJantan = Domba::where('jenis_kelamin', 'jantan')->where('status', 'aktif')->get();
        $indukBetina = Domba::where('jenis_kelamin', 'betina')->where('status', 'aktif')->get();

        return view('domba.edit', compact('domba', 'indukJantan', 'indukBetina'));
    }

    // Update data domba
    public function update(Request $request, Domba $domba)
    {
        $validated = $request->validate([
            'nama'            => 'nullable|string|max:100',
            'ras'             => 'required|string|max:100',
            'berat_badan'     => 'required|numeric|min:0',
            'catatan_kesehatan' => 'nullable|string',
            'status'          => 'required|in:aktif,dijual,mati',
        ]);

        $domba->update($validated);

        return redirect()->route('domba.show', $domba)->with('success', 'Data domba berhasil diperbarui.');
    }

    // Hapus domba (soft delete)
    public function destroy(Domba $domba)
    {
        $domba->delete();
        return redirect()->route('domba.index')->with('success', 'Data domba berhasil dihapus.');
    }
}
