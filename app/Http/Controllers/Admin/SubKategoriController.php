<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SubKategoriExport;

class SubKategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = SubKategori::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('nama', 'like', "%{$search}%");
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Define allowed sort fields
        $allowedSortFields = ['nama', 'created_at'];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $subKategoris = $query->paginate(10)->withQueryString();

        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.sub-kategori.partials.table', compact('subKategoris'));
        }

        return view('admin.sub-kategori.index', compact('subKategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sub-kategori.create');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $subKategori = SubKategori::findOrFail($id);
        return view('admin.sub-kategori.show', compact('subKategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $subKategori = SubKategori::findOrFail($id);
        return view('admin.sub-kategori.edit', compact('subKategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Handle AJAX submission
        if ($request->expectsJson()) {
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255|unique:sub_kategori,nama',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            try {
                $subKategori = SubKategori::create([
                    'nama' => $request->nama,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Sub Kategori berhasil ditambahkan',
                    'subKategori' => $subKategori,
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan sub kategori: ' . $e->getMessage(),
                ], 500);
            }
        }

        // Regular form submission
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:sub_kategori,nama',
        ]);

        try {
            $subKategori = SubKategori::create($validated);

            // Check if there's a redirect_to parameter (from asset create page)
            if ($request->has('redirect_to') && $request->redirect_to === 'asset_create') {
                return redirect()->route('asset-barang.create')
                    ->with('new_sub_kategori_id', $subKategori->id)
                    ->with('success', 'Sub Kategori berhasil ditambahkan. Silakan pilih sub kategori yang baru ditambahkan.');
            }

            return redirect()->route('admin.sub-kategori.index')
                ->with('success', 'Sub Kategori berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan sub kategori: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:sub_kategori,nama,' . $id,
        ]);

        try {
            $subKategori = SubKategori::findOrFail($id);
            $subKategori->update($validated);

            return redirect()->route('admin.sub-kategori.index')
                ->with('success', 'Sub Kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui sub kategori: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $subKategori = SubKategori::findOrFail($id);

            // Check if sub kategori is being used in asset_barangs
            if ($subKategori->assetBarangs()->exists()) {
                return redirect()->back()
                    ->with('error', 'Sub Kategori tidak dapat dihapus karena sedang digunakan pada asset barang.');
            }

            $subKategori->delete();

            return redirect()->back()
                ->with('success', 'Sub Kategori berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus sub kategori. Pastikan tidak sedang digunakan.');
        }
    }

    /**
     * Bulk delete sub kategoris.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:sub_kategori,id',
        ]);

        try {
            // Check if any of the selected sub kategoris are being used
            $usedSubKategoris = SubKategori::whereIn('id', $validated['ids'])
                ->whereHas('assetBarangs')
                ->exists();

            if ($usedSubKategoris) {
                return redirect()->route('admin.sub-kategori.index')
                    ->with('error', 'Beberapa sub kategori tidak dapat dihapus karena sedang digunakan pada asset barang.');
            }

            $count = SubKategori::whereIn('id', $validated['ids'])->count();
            SubKategori::whereIn('id', $validated['ids'])->delete();

            return redirect()->route('admin.sub-kategori.index')
                ->with('success', $count . ' sub kategori berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.sub-kategori.index')
                ->with('error', 'Gagal menghapus sub kategori: ' . $e->getMessage());
        }
    }

    /**
     * Export sub kategori to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'sub_kategori_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new SubKategoriExport($request), $fileName);
    }
}
