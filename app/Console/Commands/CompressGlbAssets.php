<?php

namespace App\Console\Commands;

use App\Models\ArAsset;
use App\Services\GlbCompressorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CompressGlbAssets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ar:compress-glb {--force : Re-compress all GLB assets even if previously processed}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compress all 3D GLB/GLTF assets in storage using Draco mesh compression';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info("Scanning AR assets storage for 3D GLB/GLTF models...");

        $assets = ArAsset::whereNotNull('model_file_path')->get();
        if ($assets->isEmpty()) {
            $this->warn("No AR assets found in database.");
            return Command::SUCCESS;
        }

        $disk = Storage::disk('public');
        $count = 0;
        $totalOriginal = 0;
        $totalCompressed = 0;

        foreach ($assets as $asset) {
            $relativePath = $asset->model_file_path;
            if (!$disk->exists($relativePath)) {
                $this->warn("[-] Asset ID {$asset->id} ('{$asset->title}'): File not found at {$relativePath}");
                continue;
            }

            $this->line("Processing [ID {$asset->id}] '{$asset->title}' ({$relativePath})...");

            $result = GlbCompressorService::compress($relativePath);
            $status = $result['status'] ?? 'unknown';

            if ($status === 'compressed') {
                $count++;
                $origKb = round($result['original_size'] / 1024, 1);
                $compKb = round($result['compressed_size'] / 1024, 1);
                $savings = $result['savings_percent'];
                $totalOriginal += $result['original_size'];
                $totalCompressed += $result['compressed_size'];

                $this->info("  [✓] COMPRESSED ({$result['tool']}): {$origKb} KB -> {$compKb} KB (Saved {$savings}%)");
            } elseif ($status === 'retained_original') {
                $this->comment("  [i] Skipped: Original file is already highly optimal.");
            } elseif ($status === 'skipped') {
                $this->comment("  [i] Skipped: {$result['reason']}");
            } else {
                $this->error("  [!] Failed: " . ($result['reason'] ?? 'Unknown error'));
            }
        }

        $this->newLine();
        if ($count > 0) {
            $totOrigMb = round($totalOriginal / (1024 * 1024), 2);
            $totCompMb = round($totalCompressed / (1024 * 1024), 2);
            $totSavedPercent = round((($totalOriginal - $totalCompressed) / $totalOriginal) * 100, 1);

            $this->info("Successfully compressed {$count} 3D asset(s)!");
            $this->info("Total size before: {$totOrigMb} MB | Total size after: {$totCompMb} MB | Total savings: {$totSavedPercent}%");
        } else {
            $this->info("All GLB assets scanned. No further compression needed.");
        }

        return Command::SUCCESS;
    }
}
