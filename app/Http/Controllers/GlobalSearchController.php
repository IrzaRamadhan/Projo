<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FaqBantuan;
use App\Models\Vendor;
use App\Models\Lokasi;
use Illuminate\Support\Facades\Log;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query', '');
        $scope = $request->input('scope', 'all');
        
        if (strlen($query) < 2) {
            return response()->json([
                'status' => 'error',
                'message' => 'Query minimal 2 karakter',
                'data' => []
            ], 400);
        }

        try {
            if ($scope === 'all') {
                $results = [
                    'users' => $this->searchUsers($query),
                    'faq' => $this->searchFaq($query),
                    'vendor' => $this->searchVendor($query),
                    'lokasi' => $this->searchLokasi($query),
                ];
            } else {
                $results = $this->searchModule($scope, $query);
            }

            return response()->json([
                'status' => 'success',
                'data' => $results,
                'query' => $query,
                'scope' => $scope
            ]);

        } catch (\Exception $e) {
            Log::error('Global search error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mencari data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function searchModule($module, $query)
    {
        switch ($module) {
            case 'users':
                return ['users' => $this->searchUsers($query)];
            case 'faq':
                return ['faq' => $this->searchFaq($query)];
            case 'vendor':
                return ['vendor' => $this->searchVendor($query)];
            case 'lokasi':
                return ['lokasi' => $this->searchLokasi($query)];
            default:
                return [];
        }
    }

    private function searchUsers($query)
    {
        try {
            $users = User::with('role')
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhere('username', 'like', "%{$query}%");
                })
                ->limit(5)
                ->get();

            return $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'username' => $user->username,
                    'role' => [
                        'id' => $user->role->id ?? null,
                        'name' => $user->role->name ?? 'N/A'
                    ]
                ];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Search users error: ' . $e->getMessage());
            return [];
        }
    }

    private function searchFaq($query)
    {
        try {
            $faqs = FaqBantuan::with('role')
                ->where(function($q) use ($query) {
                    $q->where('judul', 'like', "%{$query}%")
                      ->orWhere('jawaban', 'like', "%{$query}%");
                })
                ->limit(5)
                ->get();

            return $faqs->map(function($faq) {
                return [
                    'id' => $faq->id,
                    'judul' => $faq->judul,
                    'jawaban' => $faq->jawaban,
                    'role' => [
                        'id' => $faq->role->id ?? null,
                        'name' => $faq->role->name ?? 'N/A'
                    ]
                ];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Search FAQ error: ' . $e->getMessage());
            return [];
        }
    }

    private function searchVendor($query)
    {
        try {
            $vendors = Vendor::where('nama', 'like', "%{$query}%")
                ->limit(5)
                ->get();

            return $vendors->map(function($vendor) {
                return [
                    'id' => $vendor->id,
                    'nama' => $vendor->nama,
                ];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Search vendor error: ' . $e->getMessage());
            return [];
        }
    }

    private function searchLokasi($query)
    {
        try {
            $lokasi = Lokasi::where(function($q) use ($query) {
                    $q->where('nama', 'like', "%{$query}%")
                      ->orWhere('alamat', 'like', "%{$query}%");
                })
                ->limit(5)
                ->get();

            return $lokasi->map(function($loc) {
                return [
                    'id' => $loc->id,
                    'nama' => $loc->nama,
                    'alamat' => $loc->alamat ?? 'Tidak ada alamat',
                ];
            })->toArray();
        } catch (\Exception $e) {
            Log::error('Search lokasi error: ' . $e->getMessage());
            return [];
        }
    }
}
