<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqBantuan;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FaqBantuanExport;

class FaqBantuanController extends Controller
{
    public function index(Request $request)
    {
        $query = FaqBantuan::with('role');

        // Search functionality
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('jawaban', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($roleId = $request->get('role')) {
            $query->where('role_id', $roleId);
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Define allowed sort fields to prevent SQL injection
        $allowedSortFields = [
            'judul',
            'created_at'
        ];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } elseif ($sortField === 'role') {
            // Special handling for role sorting (join with roles table)
            $query->join('roles', 'faq_bantuans.role_id', '=', 'roles.id')
                  ->select('faq_bantuans.*')
                  ->orderBy('roles.name', $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $data = $query->paginate(10);
        $roles = Role::all();
        
        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.faq-bantuan.partials.table', compact('data'));
        }
        
        return view('admin.faq-bantuan.index', compact('data', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.faq-bantuan.create', compact('roles'));
    }

    public function show($id)
    {
        $data = FaqBantuan::findOrFail($id);
        return view('admin.faq-bantuan.show', compact('data'));
    }

    public function edit($id)
    {
        $data = FaqBantuan::findOrFail($id);
        $roles = Role::all();
        return view('admin.faq-bantuan.edit', compact('data', 'roles'));
    }

    public function store(Request $request)
    {
        // Validate and store the new FAQ entry
        $request->validate([
            'judul' => 'required|string|max:255',
            'jawaban' => 'required|string|min:10',
            'role_id' => 'required|exists:roles,id'
        ]);

        // Debug: Log the request data to check CKEditor content
        Log::info('FAQ Store Request Data:', [
            'judul' => $request->judul,
            'jawaban' => $request->jawaban,
            'jawaban_length' => strlen($request->jawaban),
            'role_id' => $request->role_id
        ]);

        try {
            $faq = FaqBantuan::create([
                'judul' => $request->judul,
                'jawaban' => $request->jawaban,
                'role_id' => $request->role_id
            ]);

            Log::info('FAQ Created Successfully:', ['id' => $faq->id]);

            return redirect()->route('admin.faq-bantuan.index')
                           ->with('success', 'FAQ Bantuan berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('FAQ Store Error:', ['error' => $e->getMessage()]);
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Terjadi kesalahan saat menyimpan FAQ: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        // Validate and update the FAQ entry
        $request->validate([
            'judul' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'role_id' => 'required|exists:roles,id',
        ]);

        $faq = FaqBantuan::findOrFail($id);
        $faq->update($request->only(['judul', 'jawaban', 'role_id']));

        return redirect()->route('admin.faq-bantuan.index')->with('success', 'FAQ Bantuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $faq = FaqBantuan::findOrFail($id);
            $faqTitle = $faq->judul;
            
            $faq->delete();
            
            Log::info('FAQ Deleted Successfully:', [
                'id' => $id,
                'title' => $faqTitle
            ]);

            return redirect()->route('admin.faq-bantuan.index')
                           ->with('success', 'FAQ "' . $faqTitle . '" berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('FAQ Delete Error:', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.faq-bantuan.index')
                           ->with('error', 'Terjadi kesalahan saat menghapus FAQ: ' . $e->getMessage());
        }
    }

    /**
     * Bulk delete selected FAQ & Bantuan items
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:faq_bantuans,id'
        ]);

        try {
            $count = FaqBantuan::whereIn('id', $validated['ids'])->count();
            FaqBantuan::whereIn('id', $validated['ids'])->delete();

            Log::info('FAQ Bulk Delete Successfully', [
                'count' => $count,
                'ids' => $validated['ids']
            ]);

            return redirect()->route('admin.faq-bantuan.index')
                ->with('success', $count . ' FAQ berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('FAQ Bulk Delete Error', [
                'ids' => $request->input('ids'),
                'error' => $e->getMessage()
            ]);
            return redirect()->route('admin.faq-bantuan.index')
                ->with('error', 'Gagal menghapus beberapa FAQ: ' . $e->getMessage());
        }
    }

    /**
     * Export FAQ Bantuan to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'faq_bantuan_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new FaqBantuanExport($request), $fileName);
    }
}
