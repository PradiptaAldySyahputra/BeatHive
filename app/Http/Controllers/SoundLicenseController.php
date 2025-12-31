<?php

namespace App\Http\Controllers;

use App\Models\SoundLicense;
use Illuminate\Http\Request;

class SoundLicenseController extends Controller
{
    /**
     * Menampilkan daftar lisensi.
     */
    public function index()
    {
        // Diurutkan berdasarkan sort_order (kecil ke besar) agar tampilan di pricing table rapi
        $licenses = SoundLicense::orderBy('sort_order', 'asc')->paginate(10);

        return view('sound_licenses.index', compact('licenses'));
    }

    /**
     * Form tambah lisensi baru.
     */
    public function create()
    {
        return view('sound_licenses.create');
    }

    /**
     * Simpan lisensi baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:sound_licenses,name',
            'type'        => 'required|string|max:50', // e.g. personal, commercial
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'features'    => 'nullable|string', // Input dari textarea (string)
        ]);

        // Logic: Konversi String Textarea -> Array JSON
        $features = [];
        if ($request->filled('features')) {
            // Pecah berdasarkan baris baru (\n), hapus spasi, hapus baris kosong
            $lines = preg_split("/\r\n|\n|\r/", $request->features);
            $features = array_values(array_filter(array_map('trim', $lines)));
        }

        SoundLicense::create([
            'name'        => $request->name,
            'type'        => $request->type, // Kolom baru
            'description' => $request->description,
            'price'       => $request->price,
            'sort_order'  => $request->sort_order ?? 0, // Kolom baru
            'features'    => $features, // Disimpan otomatis sebagai JSON oleh Model Casts
        ]);

        return redirect()
            ->route('sound_licenses.index')
            ->with('success', 'License created successfully!');
    }

    /**
     * Menampilkan detail lisensi.
     * Method ini PENTING ada jika menggunakan Route::resource
     * untuk mencegah error "Method show does not exist".
     */
    public function show(SoundLicense $sound_license)
    {
        // Redirect ke edit saja karena detail sudah terlihat di index/edit
        return redirect()->route('sound_licenses.edit', $sound_license);
    }

    /**
     * Form edit lisensi.
     */
    public function edit(SoundLicense $sound_license)
    {
        return view('sound_licenses.edit', compact('sound_license'));
    }

    /**
     * Update data lisensi.
     */
    public function update(Request $request, SoundLicense $sound_license)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:sound_licenses,name,' . $sound_license->id,
            'type'        => 'required|string|max:50',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'features'    => 'nullable|string',
        ]);

        // Logic: Konversi String Textarea -> Array JSON
        $features = [];
        if ($request->filled('features')) {
            $lines = preg_split("/\r\n|\n|\r/", $request->features);
            $features = array_values(array_filter(array_map('trim', $lines)));
        } else {
            // Jika kosong, set array kosong (agar tidak null di JSON)
            $features = [];
        }

        $sound_license->update([
            'name'        => $request->name,
            'type'        => $request->type,
            'description' => $request->description,
            'price'       => $request->price,
            'sort_order'  => $request->sort_order ?? 0,
            'features'    => $features,
        ]);

        return redirect()
            ->route('sound_licenses.index')
            ->with('success', 'License updated successfully!');
    }

    /**
     * Hapus lisensi.
     */
    public function destroy(SoundLicense $sound_license)
    {
        $sound_license->delete();

        return redirect()
            ->route('sound_licenses.index')
            ->with('success', 'License deleted successfully.');
    }
}