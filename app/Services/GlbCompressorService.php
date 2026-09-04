<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class GlbCompressorService
{
    /**
     * Compress a .glb or .gltf file using Draco mesh compression if tools are available.
     * 
     * SAFE GUARANTEE: Never throws uncaught exceptions. If tools are missing or compression fails,
     * it logs an informational message and leaves the original uploaded file 100% intact.
     *
     * @param string $relativeStoragePath Relative path in 'public' disk (e.g. 'ar_assets/models/file.glb')
     * @return array Result metadata
     */
    public static function compress(string $relativeStoragePath): array
    {
        $disk = Storage::disk('public');

        if (!$disk->exists($relativeStoragePath)) {
            return [
                'status' => 'skipped',
                'reason' => 'File tidak ditemukan di storage',
            ];
        }

        $fullPath = $disk->path($relativeStoragePath);
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        if (!in_array($extension, ['glb', 'gltf'])) {
            return [
                'status' => 'skipped',
                'reason' => 'File bukan berformat 3D (.glb atau .gltf)',
            ];
        }

        try {
            $originalSize = filesize($fullPath);
            if ($originalSize === false || $originalSize === 0) {
                return ['status' => 'skipped', 'reason' => 'Ukuran file 0 byte'];
            }

            // Find available CLI 3D compression tool on host OS
            $tool = static::findAvailableTool();
            if (!$tool) {
                Log::info("[GlbCompressorService] Tools CLI kompresi 3D (gltf-transform/gltf-pipeline/npx) tidak tersedia di server. File GLB asli tetap disimpan dengan aman.", [
                    'file' => $relativeStoragePath,
                    'size_bytes' => $originalSize,
                ]);
                return [
                    'status' => 'skipped',
                    'reason' => 'Tools CLI kompresi 3D tidak tersedia di server hosting ini',
                    'original_size' => $originalSize,
                ];
            }

            $tempCompressedPath = $fullPath . '.compressed.glb';
            if (file_exists($tempCompressedPath)) {
                @unlink($tempCompressedPath);
            }

            // Build compression command based on available tool
            $command = static::buildCommand($tool, $fullPath, $tempCompressedPath);
            $process = Process::fromShellCommandline($command);
            $process->setTimeout(180); // 3 minutes timeout max
            $process->run();

            if (!$process->isSuccessful() || !file_exists($tempCompressedPath)) {
                Log::warning("[GlbCompressorService] Proses kompresi CLI gagal atau tidak menghasilkan file output.", [
                    'command' => $command,
                    'error_output' => $process->getErrorOutput() ?: $process->getOutput(),
                    'file' => $relativeStoragePath,
                ]);
                if (file_exists($tempCompressedPath)) {
                    @unlink($tempCompressedPath);
                }
                return [
                    'status' => 'failed',
                    'reason' => 'Proses kompresi gagal',
                    'original_size' => $originalSize,
                ];
            }

            $compressedSize = filesize($tempCompressedPath);

            // Only swap if compressed file is valid & smaller than original
            if ($compressedSize !== false && $compressedSize > 0 && $compressedSize < $originalSize) {
                @rename($tempCompressedPath, $fullPath);
                $savingsBytes = $originalSize - $compressedSize;
                $savingsPercent = round(($savingsBytes / $originalSize) * 100, 1);

                Log::info("[GlbCompressorService] Berhasil mengompresi file GLB 3D!", [
                    'file' => $relativeStoragePath,
                    'tool_used' => $tool,
                    'original_size_kb' => round($originalSize / 1024, 1),
                    'compressed_size_kb' => round($compressedSize / 1024, 1),
                    'savings_percent' => $savingsPercent . '%',
                ]);

                return [
                    'status' => 'compressed',
                    'tool' => $tool,
                    'original_size' => $originalSize,
                    'compressed_size' => $compressedSize,
                    'savings_percent' => $savingsPercent,
                ];
            } else {
                if (file_exists($tempCompressedPath)) {
                    @unlink($tempCompressedPath);
                }
                Log::info("[GlbCompressorService] File terkompresi tidak lebih kecil dari asli. Tetap menggunakan file asli.", [
                    'file' => $relativeStoragePath,
                    'original_size' => $originalSize,
                    'compressed_size' => $compressedSize,
                ]);
                return [
                    'status' => 'retained_original',
                    'reason' => 'Ukuran file asli sudah sangat efisien',
                    'original_size' => $originalSize,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning("[GlbCompressorService] Exception terjadi saat kompresi GLB. Asset tersimpan normal tanpa kompresi.", [
                'file' => $relativeStoragePath,
                'error' => $e->getMessage(),
            ]);
            return [
                'status' => 'error',
                'reason' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check which 3D compression tool is available on the system environment.
     */
    protected static function findAvailableTool(): ?string
    {
        // 1. Direct gltf-transform
        $testProcess = Process::fromShellCommandline('command -v gltf-transform');
        $testProcess->run();
        if ($testProcess->isSuccessful() && trim($testProcess->getOutput()) !== '') {
            return 'gltf-transform';
        }

        // 2. Direct gltf-pipeline
        $testProcess = Process::fromShellCommandline('command -v gltf-pipeline');
        $testProcess->run();
        if ($testProcess->isSuccessful() && trim($testProcess->getOutput()) !== '') {
            return 'gltf-pipeline';
        }

        // 3. npx available
        $testProcess = Process::fromShellCommandline('command -v npx');
        $testProcess->run();
        if ($testProcess->isSuccessful() && trim($testProcess->getOutput()) !== '') {
            return 'npx-gltf-pipeline';
        }

        return null;
    }

    /**
     * Generate CLI command string based on tool available.
     */
    protected static function buildCommand(string $tool, string $input, string $output): string
    {
        $escapedInput = escapeshellarg($input);
        $escapedOutput = escapeshellarg($output);

        return match ($tool) {
            'gltf-transform' => "gltf-transform optimize {$escapedInput} {$escapedOutput} --weld --draco",
            'gltf-pipeline' => "gltf-pipeline -i {$escapedInput} -o {$escapedOutput} -d",
            'npx-gltf-pipeline' => "npx -y gltf-pipeline -i {$escapedInput} -o {$escapedOutput} -d",
            'npx-gltf-transform' => "npx -y @gltf-transform/cli optimize {$escapedInput} {$escapedOutput} --weld --draco",
            default => "gltf-transform optimize {$escapedInput} {$escapedOutput} --weld --draco",
        };
    }
}
