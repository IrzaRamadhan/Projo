<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class BackfillAsetChildrenCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assets:backfill-children-count {--closure : Backfill asset_closure from asset_parent_id relationships}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill children_count in asset_barangs from existing asset_parent_id values (and optional asset_closure).';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting backfill: migrate asset_parent_id -> ci_relation (contains) and recalc children_count');

        $conn = DB::connection();
        $table = 'asset_barangs';

        if (! Schema::hasTable($table)) {
            $this->error("Table {$table} does not exist.");
            return 1;
        }

        // Ensure ci_relation table exists
        if (! Schema::hasTable('ci_relation')) {
            $this->error('Table ci_relation not found; cannot migrate containment relations.');
            return 1;
        }

        $this->info('Scanning asset_barangs with asset_parent_id...');
        $now = Carbon::now();

        // Process in chunks to avoid memory issues
        $conn->table($table)->whereNotNull('asset_parent_id')->orderBy('id')->chunk(500, function ($rows) use ($conn, $now) {
            foreach ($rows as $r) {
                // Upsert into ci_relation as containment relation
                $exists = $conn->table('ci_relation')->where('source_ci_id', $r->asset_parent_id)
                    ->where('source_ci_type', 'asset_barang')
                    ->where('target_ci_id', $r->id)
                    ->where('target_ci_type', 'asset_barang')
                    ->where('relation_type', 'contains')
                    ->exists();

                if (! $exists) {
                    $conn->table('ci_relation')->insert([
                        'source_ci_id' => $r->asset_parent_id,
                        'source_ci_type' => 'asset_barang',
                        'target_ci_id' => $r->id,
                        'target_ci_type' => 'asset_barang',
                        'relation_type' => 'contains',
                        'metadata' => null,
                        'status' => 'active',
                        // 'created_by' => 0, // TODO: Field removed from migration
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });

        $this->info('Containment relations migrated into ci_relation. Now nulling asset_parent_id and recalculating flags/counts...');

        // Null out asset_parent_id and set is_child based on ci_relation
        $conn->table($table)->update(['asset_parent_id' => null]);

        // Reset counts
        $conn->table($table)->update(['children_count' => 0, 'is_parent' => 0, 'is_child' => 0]);

        // Compute children_count from ci_relation (relation_type = contains)
        $groups = $conn->table('ci_relation')
            ->select('source_ci_id', DB::raw('count(*) as cnt'))
            ->where('source_ci_type', 'asset_barang')
            ->where('relation_type', 'contains')
            ->groupBy('source_ci_id')
            ->get();

        foreach ($groups as $g) {
            $conn->table($table)->where('id', $g->source_ci_id)->update(['children_count' => $g->cnt, 'is_parent' => ($g->cnt > 0 ? 1 : 0)]);
        }

        // Set is_child based on ci_relation targets
        $targets = $conn->table('ci_relation')
            ->select('target_ci_id')
            ->where('target_ci_type', 'asset_barang')
            ->where('relation_type', 'contains')
            ->groupBy('target_ci_id')
            ->get();

        foreach ($targets as $t) {
            $conn->table($table)->where('id', $t->target_ci_id)->update(['is_child' => 1]);
        }

        $this->info('children_count / is_parent / is_child recalculated from ci_relation.');

        if ($this->option('closure')) {
            if (! Schema::hasTable('asset_closure')) {
                $this->warn('Table asset_closure not found; skipping closure backfill.');
                return 0;
            }

            $this->info('Backfilling asset_closure from ci_relation (contains) relationships (this may take a while)...');
            // Clear closure table and build from ci_relation parent map
            $conn->table('asset_closure')->truncate();

            // Build parent map: target -> source (assume single parent per target)
            $parents = $conn->table('ci_relation')
                ->select('target_ci_id', 'source_ci_id')
                ->where('relation_type', 'contains')
                ->where('source_ci_type', 'asset_barang')
                ->where('target_ci_type', 'asset_barang')
                ->get()
                ->keyBy('target_ci_id');

            $assets = $conn->table($table)->select('id')->get()->pluck('id')->toArray();

            $insertBatch = [];

            foreach ($assets as $aid) {
                // self relation
                $insertBatch[] = [
                    'ancestor_id' => $aid,
                    'descendant_id' => $aid,
                    'depth' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                // walk ancestors using parents map
                $depth = 1;
                $cur = $parents[$aid]->source_ci_id ?? null;
                $visited = [];
                while ($cur && ! in_array($cur, $visited)) {
                    $visited[] = $cur;
                    $insertBatch[] = [
                        'ancestor_id' => $cur,
                        'descendant_id' => $aid,
                        'depth' => $depth,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $cur = $parents[$cur]->source_ci_id ?? null;
                    $depth++;
                }

                if (count($insertBatch) >= 1000) {
                    $conn->table('asset_closure')->insert($insertBatch);
                    $insertBatch = [];
                }
            }

            if (count($insertBatch)) $conn->table('asset_closure')->insert($insertBatch);
            $this->info('asset_closure backfill complete.');
        }

        $this->info('Backfill complete.');
        return 0;
    }
}
