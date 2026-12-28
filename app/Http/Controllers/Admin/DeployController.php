<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class DeployController extends Controller
{
    public function index()
    {
        $statusOutput = '';
        try {
            Artisan::call('migrate:status');
            $statusOutput = trim(Artisan::output());
        } catch (\Throwable $e) {
            Log::error('Failed to read migration status', ['error' => $e->getMessage()]);
            $statusOutput = 'Tidak dapat membaca status migrasi.';
        }

        return view('admin.deploy', compact('statusOutput'));
    }

    public function migrate(Request $request)
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = trim(Artisan::output());

            try {
                Artisan::call('storage:link');
            } catch (\Throwable $e) {
                // Shared hosting may disable symlink()
            }

            Artisan::call('optimize:clear');

            return back()
                ->with('success', 'Migrasi database berhasil dijalankan dan cache dibersihkan.')
                ->with('artisan_output', $output ?: 'Nothing to migrate.');
        } catch (\Throwable $e) {
            Log::error('Admin migration failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['deploy' => 'Migrasi gagal dijalankan. Periksa log aplikasi atau koneksi database.']);
        }
    }

    public function clearCache(Request $request)
    {
        try {
            Artisan::call('optimize:clear');
            return back()
                ->with('success', 'Seluruh cache aplikasi (config, route, view, cache) berhasil dibersihkan.')
                ->with('artisan_output', trim(Artisan::output()));
        } catch (\Throwable $e) {
            Log::error('Admin cache clear failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['deploy' => 'Gagal membersihkan cache aplikasi.']);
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
            Artisan::call('migrate', ['--force' => true]);
            $output = trim(Artisan::output());
            Artisan::call('optimize:clear');

            return response()->json([
                'status' => 'ok',
                'output' => $output ?: 'Nothing to migrate.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Webhook migration failed', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => 'Migration failed'], 500);
        }
    }
}
