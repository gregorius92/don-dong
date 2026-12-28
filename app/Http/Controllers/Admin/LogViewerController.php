<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LogViewerController extends Controller
{
    public function index(Request $request)
    {
        $logDir = storage_path('logs');
        $files = $this->getLogFiles($logDir);

        $selectedFile = basename((string) $request->query('file', $files[0] ?? 'laravel.log'));
        if (!in_array($selectedFile, $files, true)) {
            $selectedFile = $files[0] ?? null;
        }

        $lineLimit = (int) $request->query('lines', 200);
        if (!in_array($lineLimit, [100, 200, 500, 1000], true)) {
            $lineLimit = 200;
        }

        $levelFilter = strtoupper((string) $request->query('level', 'ALL'));
        if (!in_array($levelFilter, ['ALL', 'ERROR', 'WARNING', 'INFO', 'DEBUG'], true)) {
            $levelFilter = 'ALL';
        }

        $lines = [];
        $fileSize = 0;
        $lastModified = null;

        if ($selectedFile) {
            $resolved = $this->resolveSafeLogPath($logDir, $selectedFile);
            if ($resolved && is_file($resolved) && is_readable($resolved)) {
                $fileSize = filesize($resolved) ?: 0;
                $lastModified = date('Y-m-d H:i:s', filemtime($resolved));
                $lines = $this->tailLines($resolved, $lineLimit, $levelFilter);
            }
        }

        return view('admin.logs', compact(
            'files',
            'selectedFile',
            'lineLimit',
            'levelFilter',
            'lines',
            'fileSize',
            'lastModified'
        ));
    }

    public function clear(Request $request)
    {
        $logDir = storage_path('logs');
        $files = $this->getLogFiles($logDir);
        $selectedFile = basename((string) $request->input('file', ''));

        if (!in_array($selectedFile, $files, true)) {
            return back()->withErrors(['log' => 'File log tidak valid.']);
        }

        $resolved = $this->resolveSafeLogPath($logDir, $selectedFile);
        if ($resolved && is_writable($resolved)) {
            file_put_contents($resolved, '');
            return redirect()
                ->route('admin.logs.index', ['file' => $selectedFile])
                ->with('success', "Isi log {$selectedFile} berhasil dikosongkan.");
        }

        return back()->withErrors(['log' => 'Tidak dapat mengosongkan file log.']);
    }

    private function getLogFiles(string $logDir): array
    {
        if (!is_dir($logDir)) {
            return [];
        }

        $files = collect(File::files($logDir))
            ->filter(fn ($file) => strtolower($file->getExtension()) === 'log')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->map(fn ($file) => $file->getFilename())
            ->values()
            ->all();

        return $files;
    }

    private function resolveSafeLogPath(string $logDir, string $filename): ?string
    {
        $baseDir = realpath($logDir);
        $target = realpath($logDir . DIRECTORY_SEPARATOR . basename($filename));

        if (!$baseDir || !$target) {
            return null;
        }

        if (!str_starts_with($target, $baseDir . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $target;
    }

    private function tailLines(string $path, int $limit, string $levelFilter): array
    {
        $rawLines = @file($path, FILE_IGNORE_NEW_LINES) ?: [];
        if ($levelFilter !== 'ALL') {
            $rawLines = array_values(array_filter($rawLines, function ($line) use ($levelFilter) {
                return stripos($line, '.' . $levelFilter . ':') !== false
                    || stripos($line, '[' . $levelFilter . ']') !== false;
            }));
        }

        $sliced = array_slice($rawLines, -$limit);
        return array_reverse($sliced);
    }
}
