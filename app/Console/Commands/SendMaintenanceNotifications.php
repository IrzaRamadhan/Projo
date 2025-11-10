<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MaintenanceService;
use Illuminate\Support\Facades\Log;

class SendMaintenanceNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maintenance:notify
                            {--dry-run : Run without sending notifications}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications for scheduled asset maintenance';

    protected MaintenanceService $maintenanceService;

    /**
     * Create a new command instance.
     */
    public function __construct(MaintenanceService $maintenanceService)
    {
        parent::__construct();
        $this->maintenanceService = $maintenanceService;
    }

    /**
     * Execute the console command.
     * 
     * SPRINT-2: Maintenance Scheduler
     * - Check semua asset yang perlu maintenance terjadwal
     * - Kirim notifikasi ke OPD dinas terkait, Admin Dinas terkait, dan Diskominfo
     * - Status tidak berubah, hanya kirim notifikasi
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        $this->info('🔍 Checking for assets needing scheduled maintenance...');
        
        // Get assets yang perlu maintenance
        $assets = $this->maintenanceService->getAssetsNeedingMaintenance();
        
        if ($assets->isEmpty()) {
            $this->info('✅ No assets need maintenance notification at this time.');
            return Command::SUCCESS;
        }
        
        $this->info("📋 Found {$assets->count()} asset(s) needing maintenance notification:");
        
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($assets as $asset) {
            $this->line("  • Asset ID: {$asset->id} - {$asset->nama_asset}");
            $this->line("    Dinas: {$asset->dinas->nama}");
            $this->line("    Scheduled: {$asset->tanggal_pemeliharaan->format('d M Y')}");
            
            if ($isDryRun) {
                $this->warn('    [DRY RUN] Would send notification');
                continue;
            }
            
            try {
                $this->maintenanceService->sendMaintenanceNotification($asset);
                $this->info('    ✅ Notification sent successfully');
                $successCount++;
                
            } catch (\Exception $e) {
                $this->error('    ❌ Failed to send notification: ' . $e->getMessage());
                Log::error('Maintenance notification failed', [
                    'asset_id' => $asset->id,
                    'error' => $e->getMessage(),
                ]);
                $errorCount++;
            }
        }
        
        // Summary
        $this->newLine();
        if ($isDryRun) {
            $this->info("🏁 DRY RUN completed. {$assets->count()} notification(s) would be sent.");
        } else {
            $this->info("🏁 Completed:");
            $this->info("   ✅ Success: {$successCount}");
            if ($errorCount > 0) {
                $this->error("   ❌ Failed: {$errorCount}");
            }
        }
        
        return Command::SUCCESS;
    }
}
