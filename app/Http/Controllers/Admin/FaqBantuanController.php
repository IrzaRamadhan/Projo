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
        $query = FaqBantuan::query();

        // Search functionality
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('pertanyaan', 'like', "%{$search}%")
                  ->orWhere('jawaban', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($kategori = $request->get('kategori')) {
            $query->where('kategori', $kategori);
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'urutan');
        $sortDirection = $request->get('direction', 'asc');

        // Define allowed sort fields to prevent SQL injection
        $allowedSortFields = [
            'pertanyaan',
            'kategori',
            'urutan',
            'created_at'
        ];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('urutan', 'asc');
        }

        $data = $query->paginate(10);
        
        // Get unique categories for filter
        $categories = FaqBantuan::select('kategori')->distinct()->pluck('kategori');
        
        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.faq-bantuan.partials.table', compact('data'));
        }
        
        return view('admin.faq-bantuan.index', compact('data', 'categories'));
    }

    public function create()
    {
        $categories = ['Umum', 'Akun', 'Asset', 'SDM', 'Risiko', 'Teknis'];
        return view('admin.faq-bantuan.create', compact('categories'));
    }

    public function show($id)
    {
        $data = FaqBantuan::findOrFail($id);
        return view('admin.faq-bantuan.show', compact('data'));
    }

    public function edit($id)
    {
        $data = FaqBantuan::findOrFail($id);
        $categories = ['Umum', 'Akun', 'Asset', 'SDM', 'Risiko', 'Teknis'];
        return view('admin.faq-bantuan.edit', compact('data', 'categories'));
    }

    public function store(Request $request)
    {
        // Validate and store the new FAQ entry
        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string|min:10',
            'kategori' => 'required|string|in:Umum,Akun,Asset,SDM,Risiko,Teknis',
            'urutan' => 'nullable|integer|min:0'
        ]);

        // Debug: Log the request data to check CKEditor content
        Log::info('FAQ Store Request Data:', [
            'pertanyaan' => $request->pertanyaan,
            'jawaban' => $request->jawaban,
            'jawaban_length' => strlen($request->jawaban),
            'kategori' => $request->kategori,
            'urutan' => $request->urutan
        ]);

        try {
            $faq = FaqBantuan::create([
                'pertanyaan' => $request->pertanyaan,
                'jawaban' => $request->jawaban,
                'kategori' => $request->kategori,
                'urutan' => $request->urutan ?? 0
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
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'kategori' => 'required|string|in:Umum,Akun,Asset,SDM,Risiko,Teknis',
            'urutan' => 'nullable|integer|min:0'
        ]);

        $faq = FaqBantuan::findOrFail($id);
        $faq->update($request->only(['pertanyaan', 'jawaban', 'kategori', 'urutan']));

        return redirect()->route('admin.faq-bantuan.index')->with('success', 'FAQ Bantuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $faq = FaqBantuan::findOrFail($id);
            $faqTitle = $faq->pertanyaan;
            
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
