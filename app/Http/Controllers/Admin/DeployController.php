<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\BufferedOutput;

class DeployController extends Controller
{
    public function index()
    {
        $statusOutput = '';
        try {
            $migrator = app('migrator');
            $files = $migrator->getMigrationFiles(database_path('migrations'));
            $ran = $migrator->getRepository()->repositoryExists()
                ? $migrator->getRepository()->getRan()
                : [];

            $lines = [];
            foreach (array_keys($files) as $name) {
                $status = in_array($name, $ran, true) ? '[Ran]' : '[Pending]';
                $lines[] = sprintf('%-65s %s', $name, $status);
            }
            $statusOutput = implode(PHP_EOL, $lines) ?: 'Tidak ada file migrasi.';
        } catch (\Throwable $e) {
            Log::error('Failed to read migration status', ['error' => $e->getMessage()]);
            $statusOutput = 'Tidak dapat membaca status migrasi: ' . $e->getMessage();
        }

        return view('admin.deploy', compact('statusOutput'));
    }

    public function migrate(Request $request)
    {
        try {
            $output = $this->runMigrationsSafely();
            $this->clearFilesSafely();

            return back()
                ->with('success', 'Migrasi database berhasil dijalankan dan cache dibersihkan.')
                ->with('artisan_output', $output);
        } catch (\Throwable $e) {
            Log::error('Admin migration failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['deploy' => 'Migrasi gagal dijalankan: ' . $e->getMessage()]);
        }
    }

    public function clearCache(Request $request)
    {
        try {
            $cleared = $this->clearFilesSafely();
            return back()
                ->with('success', 'Seluruh cache aplikasi berhasil dibersihkan.')
                ->with('artisan_output', $cleared);
        } catch (\Throwable $e) {
            Log::error('Admin cache clear failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['deploy' => 'Gagal membersihkan cache: ' . $e->getMessage()]);
        }
    }

    public function optimize(Request $request)
    {
        try {
            $output = $this->optimizeSafely();
            return back()
                ->with('success', 'Website berhasil di-optimize (cache config, route, dan view aktif).')
                ->with('artisan_output', $output);
        } catch (\Throwable $e) {
            Log::error('Admin optimize failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['deploy' => 'Gagal melakukan optimize: ' . $e->getMessage()]);
        }
    }

    public function webhookMigrate(Request $request)
    {
        $expected = (string) config('services.deploy.token');
        $provided = (string) $request->header('X-Deploy-Token', '');

        if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {
            $output = $this->runMigrationsSafely();
            $clearInfo = $this->clearFilesSafely();
            $optInfo = $this->optimizeSafely();

            return response()->json([
                'status' => 'ok',
                'output' => $output . "\n" . $clearInfo . "\n" . $optInfo,
            ]);
        } catch (\Throwable $e) {
            Log::error('Webhook migration failed', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => 'Migration failed'], 500);
        }
    }

    private function runMigrationsSafely(): string
    {
        $migrator = app('migrator');
        if (!$migrator->getRepository()->repositoryExists()) {
            $migrator->getRepository()->createRepository();
        }

        $ranBefore = $migrator->getRepository()->getRan();
        $migrator->run([database_path('migrations')]);
        $ranAfter = $migrator->getRepository()->getRan();

        $newlyRan = array_values(array_diff($ranAfter, $ranBefore));
        if (empty($newlyRan)) {
            return 'Nothing to migrate.';
        }

        return "Migrated:\n- " . implode("\n- ", $newlyRan);
    }

    private function clearFilesSafely(): string
    {
        $summary = [];

        try {
            Cache::flush();
            $summary[] = 'Application cache flushed.';
        } catch (\Throwable $e) {
            $summary[] = 'Cache flush skipped: ' . $e->getMessage();
        }

        $viewFiles = glob(storage_path('framework/views/*.php')) ?: [];
        foreach ($viewFiles as $file) {
            @unlink($file);
        }
        $summary[] = 'Compiled views cleared (' . count($viewFiles) . ' files).';

        $bootstrapTargets = ['config.php', 'routes-v7.php', 'events.php'];
        $clearedBootstrap = 0;
        foreach ($bootstrapTargets as $name) {
            $path = base_path('bootstrap/cache/' . $name);
            if (is_file($path) && @unlink($path)) {
                $clearedBootstrap++;
            }
        }
        $summary[] = 'Bootstrap cache cleared (' . $clearedBootstrap . ' files).';

        return implode("\n", $summary);
    }

    private function optimizeSafely(): string
    {
        $summary = [];
        $commands = ['config:cache', 'route:cache', 'view:cache'];

        foreach ($commands as $cmd) {
            try {
                $buffer = new BufferedOutput();
                Artisan::call($cmd, [], $buffer);
                $summary[] = $cmd . ': OK';
            } catch (\Throwable $e) {
                $summary[] = $cmd . ': skipped (' . $e->getMessage() . ')';
            }
        }

        return implode("\n", $summary);
    }
}
