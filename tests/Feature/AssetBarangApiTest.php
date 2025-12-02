<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Asset;
use App\Models\AssetBarang;
use App\Models\Lokasi;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AssetBarangApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // Create user for authentication
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role_id' => 1, // Assuming role ID 1 = Diskominfo
        ]);

        // Create related models
        $this->lokasi = Lokasi::factory()->create();
        $this->vendor = Vendor::factory()->create();
    }

    /**
     * Test unauthenticated access to asset barang endpoints
     */
    public function test_unauthenticated_cannot_access_asset_barang_endpoints(): void
    {
        $response = $this->getJson('/api/asset-barang');
        $response->assertStatus(401);

        $response = $this->getJson('/api/asset-barang/1');
        $response->assertStatus(401);
    }

    /**
     * Test authenticated user can list asset barang
     */
    public function test_authenticated_user_can_list_asset_barang(): void
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/asset-barang');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'lokasi_id',
                        'nama_asset',
                        'kode_bmd',
                        'nomor_seri',
                        'kategori',
                        'status',
                        'created_at',
                        'updated_at'
                    ],
                    'current_page',
                    'last_page',
                    'per_page',
                    'total'
                ]
            ]);
    }

    /**
     * Test search functionality for asset barang
     */
    public function test_can_search_asset_barang_by_nama(): void
    {
        Asset::factory()->create([
            'nama_asset' => 'Test Laptop Dell',
            'lokasi_id' => $this->lokasi->id,
            'vendor_id' => $this->vendor->id,
            'kategori' => 'ti',
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/asset-barang?search=Test%20Laptop');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'nama_asset'
                    ]
                ]
            ]);
    }

    /**
     * Test filter by status functionality
     */
    public function test_can_filter_asset_barang_by_status(): void
    {
        Asset::factory()->create([
            'nama_asset' => 'Test Asset Active',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/asset-barang?status=aktif');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'status',
                        'nama_asset'
                    ]
                ]
            ]);
    }

    /**
     * Test pagination functionality
     */
    public function test_asset_barang_list_pagination(): void
    {
        // Create 25 assets for pagination testing
        Asset::factory()->count(25, [
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/asset-barang?per_page=5');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'nama_asset'
                    ]
                ],
                'current_page',
                'last_page',
                'per_page',
                'total'
            ]);
    }

    /**
     * Test store new asset barang without file
     */
    public function test_can_store_asset_barang_without_file(): void
    {
        $data = [
            'lokasi_id' => $this->lokasi->id,
            'nama_asset' => 'Test Asset API',
            'kode_bmd' => 'TEST-001',
            'kategori' => 'ti',
            'periode_pemeliharaan' => 12,
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/asset-barang', $data);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'lokasi_id',
                    'nama_asset',
                    'kode_bmd',
                    'kategori',
                    'status'
                ]
            ]);
    }

    /**
     * Test store new asset barang with file upload
     */
    public function test_can_store_asset_barang_with_file(): void
    {
        Storage::fake('public');

        $file = \Illuminate\Http\UploadedFile::fake('lampiran_file.pdf', 100);
        $file->store('asset-barang', 'public');

        $data = [
            'lokasi_id' => $this->lokasi->id,
            'nama_asset' => 'Test Asset with File',
            'kode_bmd' => 'TEST-002',
            'kategori' => 'ti',
            'vendor_id' => $this->vendor->id,
            'nilai_perolehan' => 15000000,
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/asset-barang', $data, [
                'lampiran_file' => $file
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'lokasi_id',
                    'nama_asset',
                    'kode_bmd',
                    'kategori',
                    'vendor_id',
                    'nilai_perolehan',
                    'lampiran_file'
                ]
            ]);
    }

    /**
     * Test validation errors for store
     */
    public function test_store_asset_barang_validation_errors(): void
    {
        $data = [
            'nama_asset' => '', // Missing required field
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/asset-barang', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nama_asset']);
    }

    /**
     * Test show specific asset barang
     */
    public function test_can_show_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Show',
            'lokasi_id' => $this->lokasi->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/api/asset-barang/{$asset->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'lokasi_id',
                    'nama_asset',
                    'kode_bmd',
                    'kategori',
                    'status',
                    'assetBarang' => [
                        'id',
                        'sub_kategori_id',
                        'vendor_id',
                        'nilai_perolehan',
                        'lampiran_file',
                        'lampiran_link',
                        'penanggung_jawab'
                    ]
                ]
            ]);
    }

    /**
     * Test update asset barang
     */
    public function test_can_update_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Update',
            'lokasi_id' => $this->lokasi->id,
        ]);

        $updateData = [
            'nama_asset' => 'Updated Test Asset',
            'kategori' => 'non-ti',
        ];

        $response = $this->actingAs($this->user)
            ->putJson("/api/asset-barang/{$asset->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'nama_asset',
                    'kategori' => 'non-ti'
                ]
            ]);
    }

    /**
     * Test delete asset barang
     */
    public function test_can_delete_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Delete',
            'lokasi_id' => $this->lokasi->id,
        ]);

        $response = $this->actingAs($this->user)
            ->deleteJson("/api/asset-barang/{$asset->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message'
            ]);
    }

    /**
     * Test approve pending asset barang
     */
    public function test_can_approve_pending_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Approve',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/approve");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'status' => 'aktif'
                ]
            ]);
    }

    /**
     * Test reject pending asset barang
     */
    public function test_can_reject_pending_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Reject',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/reject");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'status' => 'ditolak'
                ]
            ]);
    }

    /**
     * Test start maintenance for active asset barang
     */
    public function test_can_start_maintenance_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Maintenance',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/maintenance/start");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'status' => 'pemeliharaan'
                ]
            ]);
    }

    /**
     * Test complete maintenance for asset barang
     */
    public function test_can_complete_maintenance_asset_barang(): void
    {
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Test Asset Complete Maintenance',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pemeliharaan',
        ]);

        $response = $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/maintenance/complete");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'status' => 'aktif'
                ]
            ]);
    }

    /**
     * Test asset barang business flow - full lifecycle
     */
    public function test_asset_barang_full_lifecycle(): void
    {
        // 1. Create asset (pending)
        $asset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Full Lifecycle Test',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pending',
        ]);

        // 2. Approve (pending → aktif)
        $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/approve")
            ->assertStatus(200);

        // 3. Start Maintenance (aktif → pemeliharaan)
        $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/maintenance/start")
            ->assertStatus(200);

        // 4. Complete Maintenance (pemeliharaan → aktif)
        $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$asset->id}/maintenance/complete")
            ->assertStatus(200);

        // 5. Verify final state is aktif
        $response = $this->actingAs($this->user)
            ->getJson("/api/asset-barang/{$asset->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'status' => 'aktif'
                ]
            ]);
    }

    /**
     * Test API rate limiting
     */
    public function test_api_rate_limiting(): void
    {
        // Make multiple rapid requests to test rate limiting
        $responses = [];

        for ($i = 0; $i < 10; $i++) {
            $responses[] = $this->actingAs($this->user)
                ->getJson('/api/asset-barang');
        }

        // First few requests should succeed
        for ($i = 0; $i < 5; $i++) {
            $responses[$i]->assertStatus(200);
        }

        // Later requests should be rate limited
        for ($i = 5; $i < 10; $i++) {
            $responses[$i]->assertStatus(429); // Too Many Requests
        }
    }

    /**
     * Test file upload validation
     */
    public function test_file_upload_validation(): void
    {
        // Test oversized file
        $oversizedFile = \Illuminate\Http\UploadedFile::fake('oversized.pdf', 6000); // 6MB
        $data = [
            'lokasi_id' => $this->lokasi->id,
            'nama_asset' => 'Test File Upload',
            'lampiran_file' => $oversizedFile,
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/asset-barang', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['lampiran_file']);
    }

    /**
     * Test business logic - only active assets can start maintenance
     */
    public function test_only_active_assets_can_start_maintenance(): void
    {
        // Create asset with pending status
        $pendingAsset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Pending Asset',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pending',
        ]);

        // Try to start maintenance on pending asset (should fail)
        $response = $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$pendingAsset->id}/maintenance/start");

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Hanya asset dengan status aktif yang dapat dipelihara'
            ]);
    }

    /**
     * Test business logic - only active assets can propose decommission
     */
    public function test_only_active_assets_can_propose_decommission(): void
    {
        // Create asset with maintenance status
        $maintenanceAsset = Asset::factory()->has('assetBarang')->create([
            'nama_asset' => 'Maintenance Asset',
            'lokasi_id' => $this->lokasi->id,
            'status' => 'pemeliharaan',
        ]);

        // Try to propose decommission on maintenance asset (should fail)
        $response = $this->actingAs($this->user)
            ->postJson("/api/asset-barang/{$maintenanceAsset->id}/decommission/propose");

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Hanya asset dengan status aktif yang dapat diajukan decommission'
            ]);
    }
}