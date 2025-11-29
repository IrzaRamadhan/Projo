<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LokasiExport;

class LokasiController extends Controller
{

    public function index(Request $request)
    {
        $query = Lokasi::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSortFields = ['nama', 'created_at'];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $lokasis = $query->paginate(10)->withQueryString();

        // AJAX response
        if ($request->ajax()) {
            return view('admin.lokasi.partials.table', compact('lokasis'));
        }

        return view('admin.lokasi.index', compact('lokasis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.lokasi.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lokasi $lokasi)
    {
        return view('admin.lokasi.show', compact('lokasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lokasi $lokasi)
    {
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if it's an AJAX request
        if ($request->expectsJson()) {
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
                'alamat' => 'required|string',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'keterangan' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            try {
                $lokasi = Lokasi::create([
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'keterangan' => $request->keterangan,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Lokasi berhasil ditambahkan',
                    'lokasi' => $lokasi
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan lokasi: ' . $e->getMessage()
                ], 500);
            }
        }

        // Regular form submission
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'alamat' => 'required|string',
        ]);

        try {
            $lokasi = Lokasi::create($validated);

            // Redirect back to the form that opened this page with lokasi_id in session
            return redirect()->route('admin.lokasi.index')
                ->with('success', 'Lokasi berhasil ditambahkan!')
                ->with('new_lokasi_id', $lokasi->id);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan lokasi: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lokasi $lokasi)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'alamat' => 'required|string',
        ]);

        try {
            $lokasi->update($validated);

            return redirect()->route('admin.lokasi.index')
                ->with('success', 'Lokasi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui lokasi: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lokasi $lokasi)
    {
        try {
            $lokasi->delete();
            return redirect()->route('admin.lokasi.index')
                ->with('success', 'Lokasi berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.lokasi.index')
                ->with('error', 'Gagal menghapus lokasi. Pastikan tidak sedang digunakan.');
        }
    }

    /**
     * Bulk delete lokasi items.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:lokasi,id',
        ]);

        $count = Lokasi::whereIn('id', $validated['ids'])->count();
        Lokasi::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('admin.lokasi.index')
            ->with('success', $count . ' lokasi berhasil dihapus.');
    }

    /**
     * Export lokasi to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'lokasi_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new LokasiExport($request), $fileName);
    }
}
