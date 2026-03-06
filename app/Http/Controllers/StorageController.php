<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StorageController extends Controller
{
    /**
     * Serve a file from the public storage disk by path in query ?f= (getimg-style; no standalone PHP needed).
     */
    public function getimg(Request $request)
    {
        $f = $request->query('f', '');
        $f = trim(str_replace('\\', '/', (string) $f), '/');
        if ($f === '' || str_contains($f, '..') || str_contains($f, "\0")) {
            abort(404);
        }
        if (! preg_match('/\.(jpe?g|png|gif|webp)$/i', $f)) {
            abort(404);
        }

        // Optional: ?check=1 returns JSON with path info (for debugging 404s/500s on InfinityFree)
        if ($request->query('check') === '1') {
            try {
                $disk = Storage::disk('public');
                $root = rtrim($disk->path(''), '/\\');
                $fullPath = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $f);
                return response()->json([
                    'f' => $f,
                    'disk_root' => $root,
                    'full_path' => $fullPath,
                    'file_exists' => @is_file($fullPath),
                    'root_exists' => @is_dir($root),
                    'hint' => 'If file_exists is false but root_exists is true, the file is not on the server — upload it via admin or copy storage/app/public/menu/ to the server.',
                ], 200, ['Content-Type' => 'application/json']);
            } catch (\Throwable $e) {
                return response()->json([
                    'error' => 'Server error in getimg check',
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ], 200, ['Content-Type' => 'application/json']);
            }
        }

        return $this->serve($request, $f);
    }

    /**
     * Serve a file from the public storage disk.
     * Uses streaming + explicit MIME for shared hosting (InfinityFree, etc.).
     */
    public function serve(Request $request, string $path)
    {
        $path = $this->normalizePath($path);
        if ($path === null) {
            abort(404);
        }

        $disk = Storage::disk('public');
        $root = rtrim($disk->path(''), '/\\');

        // Resolve full path and check with file_exists (reliable on shared hosting)
        $fullPath = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        $fullPath = @realpath($fullPath);

        if ($fullPath === false || ! @is_file($fullPath)) {
            if (config('app.debug')) {
                $this->abort404WithDebug($path, $root);
            }
            abort(404);
        }

        // Ensure the resolved path is still inside the disk root (security)
        $rootReal = @realpath($root);
        if ($rootReal === false) {
            abort(404);
        }
        $prefix = $rootReal . DIRECTORY_SEPARATOR;
        $underRoot = str_starts_with($fullPath, $prefix);
        if (! $underRoot && DIRECTORY_SEPARATOR === '\\') {
            $underRoot = str_starts_with(strtolower($fullPath), strtolower($prefix));
        }
        if (! $underRoot) {
            abort(404);
        }

        $mimeType = $this->getMimeType($path);
        $stream = fopen($fullPath, 'rb');
        if ($stream === false) {
            abort(500, 'Could not read file');
        }

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /**
     * Normalize and validate path; return null if invalid.
     */
    private function normalizePath(string $path): ?string
    {
        $path = str_replace('\\', '/', $path);
        $path = trim($path, "/ \t\n\r\0\x0B`");
        if ($path === '' || str_contains($path, '..') || str_contains($path, "\0")) {
            return null;
        }
        return $path;
    }

    private function abort404WithDebug(string $path, string $root): void
    {
        $attempted = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        abort(404, implode("\n", [
            'Storage file not found.',
            'Path requested: ' . $path,
            'Disk root: ' . $root,
            'Full path tried: ' . $attempted,
            'file_exists: ' . (file_exists($attempted) ? 'true' : 'false'),
            'Set STORAGE_PUBLIC_ROOT in .env to your server path if root is wrong (e.g. /home/username/htdocs/serveflow/storage/app/public).',
        ]));
    }

    private function getMimeType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
        ];

        return $map[$extension] ?? 'application/octet-stream';
    }
}
