<?php

namespace App\Http\Controllers;

use App\Models\CarEntry;
use Illuminate\Http\Request;

class CarEntryController extends Controller
{
    // Tampilkan semua mobil yang MASUK (masih di dalam)
    public function index()
    {
        $carsInside = CarEntry::inside()
            ->latest('time_in')
            ->get();
        
        return view('car-entries.index', compact('carsInside'));
    }

    // Tampilkan form tambah mobil masuk
    public function create()
    {
        return view('car-entries.create');
    }

    // Simpan mobil masuk baru
    public function store(Request $request)
    {
        $request->validate([
            'license_plate' => 'required|string|max:20',
            'driver_name' => 'nullable|string|max:100',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        CarEntry::create([
            'license_plate' => strtoupper($request->license_plate),
            'driver_name' => $request->driver_name,
            'status' => 'in',
            'time_in' => now(),
            'purpose' => $request->purpose,
            'notes' => $request->notes
        ]);

        return redirect()->route('car-entries.index')
            ->with('success', 'Mobil berhasil dicatat masuk!');
    }

    // Tampilkan history semua mobil
    public function showHistory()
    {
        $allEntries = CarEntry::latest()->paginate(20);
        return view('car-entries.history', compact('allEntries'));
    }

    // Update status mobil menjadi KELUAR
    public function markAsOut($id)
    {
        $carEntry = CarEntry::findOrFail($id);
        
        if ($carEntry->status === 'in') {
            $carEntry->markAsOut();
            return redirect()->route('car-entries.index')
                ->with('success', 'Mobil berhasil dicatat keluar!');
        }

        return redirect()->route('car-entries.index')
            ->with('error', 'Mobil sudah keluar sebelumnya!');
    }

    // Hapus data (optional)
    public function destroy($id)
    {
        $carEntry = CarEntry::findOrFail($id);
        $carEntry->delete();

        return redirect()->route('car-entries.index')
            ->with('success', 'Data berhasil dihapus!');
    }
}