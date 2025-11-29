<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VendorExport;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::query();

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

        $vendors = $query->paginate(10)->withQueryString();

        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.vendor.partials.table', compact('vendors'));
        }

        return view('admin.vendor.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.vendor.create');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendor.show', compact('vendor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendor.edit', compact('vendor'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Handle AJAX submission
        if ($request->expectsJson()) {
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|max:255',
                'kontak' => 'nullable|string|max:255',
                'alamat' => 'nullable|string',
                'keterangan' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            try {
                $vendor = Vendor::create([
                    'nama' => $request->nama,
                    'kontak' => $request->kontak,
                    'alamat' => $request->alamat,
                    'keterangan' => $request->keterangan,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Vendor berhasil ditambahkan',
                    'vendor' => $vendor,
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan vendor: ' . $e->getMessage(),
                ], 500);
            }
        }

        // Regular form submission
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        try {
            $vendor = Vendor::create($validated);
            
            // Check if there's a redirect_to parameter (from asset create page)
            if ($request->has('redirect_to') && $request->redirect_to === 'asset_create') {
                return redirect()->route('assets.create')
                    ->with('new_vendor_id', $vendor->id)
                    ->with('success', 'Vendor berhasil ditambahkan. Silakan pilih vendor yang baru ditambahkan.');
            }
            
            return redirect()->route('admin.vendor.index')
                ->with('success', 'Vendor berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan vendor: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->update($validated);

            return redirect()->route('admin.vendor.index')
                ->with('success', 'Vendor berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui vendor: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->delete();

            return redirect()->back()
                ->with('success', 'Vendor berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus vendor. Pastikan tidak sedang digunakan.');
        }
    }

    /**
     * Bulk delete vendors.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:vendors,id',
        ]);

        $count = Vendor::whereIn('id', $validated['ids'])->count();
        Vendor::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('admin.vendor.index')
            ->with('success', $count . ' vendor berhasil dihapus.');
    }

    /**
     * Export vendor to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'vendor_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new VendorExport($request), $fileName);
    }
}
