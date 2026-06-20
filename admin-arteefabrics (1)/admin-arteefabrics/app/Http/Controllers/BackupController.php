<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artisan;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\Tasks\Backup\BackupJobFactory;
use Illuminate\Support\Facades\File;
class BackupController extends Controller
{
    public function create(Request $request)
    {
        try {
            // Increase limits for backup process
            set_time_limit(300);
            ini_set('memory_limit', '512M');

            // Run backup command (database only)
            $exitCode = Artisan::call('backup:run', [
                '--only-db' => true,
            ]);

            if ($exitCode !== 0) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Backup failed with exit code: ' . $exitCode]);
                }
                return back()->with('error', 'Backup failed with exit code: ' . $exitCode);
            }

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Database backup completed successfully']);
            }
            return back()->with('success', 'Database backup completed successfully');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Backup failed: ' . $e->getMessage()]);
            }
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function downloadLatest()
    {
        try {
            $backupPath = base_path('backup/' . config('backup.backup.name', 'laravel-backup'));

            if (!File::exists($backupPath)) {
                return response()->json(['error' => 'Backup folder not found.'], 404);
            }

            // Get all files in the backup folder
            $files = File::files($backupPath);

            if (empty($files)) {
                return response()->json(['error' => 'No backup files found.'], 404);
            }

            // Sort by latest modified time
            usort($files, function ($a, $b) {
                return $b->getMTime() - $a->getMTime();
            });

            $latestFile = $files[0]->getRealPath();
            $fileName = $files[0]->getFilename();

            // Return file as download
            return response()->download($latestFile, $fileName);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Download failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * List all available backups
     */
    public function index(Request $request)
    {
        try {
            $backupPath = base_path('backup/' . config('backup.backup.name', 'laravel-backup'));

            if (!File::exists($backupPath)) {
                return response()->json([
                    'success' => true,
                    'backups' => [],
                    'total' => 0
                ]);
            }

            $files = File::files($backupPath);
            $type = $request->get('type'); // Get filter type from request

            $backups = collect($files)->map(function ($file) {
                return [
                    'name' => $file->getFilename(),
                    'path' => $file->getRealPath(),
                    'size' => $this->formatBytes($file->getSize()),
                    'date' => date('Y-m-d H:i:s', $file->getMTime()),
                    'timestamp' => $file->getMTime(),
                ];
            });

            // Filter by backup type if specified
            if ($type) {
                if ($type === 'database') {
                    // Filter for database-only backups (typically smaller files or containing 'db' in name)
                    $backups = $backups->filter(function ($backup) {
                        return strpos($backup['name'], 'database') !== false ||
                            strpos($backup['name'], 'db') !== false ||
                            $this->isLikelyDatabaseBackup($backup['name']);
                    });
                } elseif ($type === 'full') {
                    // Filter for full backups
                    $backups = $backups->filter(function ($backup) {
                        return strpos($backup['name'], 'database') === false &&
                            strpos($backup['name'], 'db') === false &&
                            !$this->isLikelyDatabaseBackup($backup['name']);
                    });
                }
            }

            $backups = $backups->sortByDesc('timestamp')->values();

            return response()->json([
                'success' => true,
                'backups' => $backups,
                'total' => $backups->count()
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to list backups: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Helper method to determine if a backup is likely a database backup
     */
    private function isLikelyDatabaseBackup($filename)
    {
        // Database backups are typically much smaller than full backups
        $filePath = base_path('backup/' . config('backup.backup.name', 'laravel-backup') . '/' . $filename);
        if (File::exists($filePath)) {
            $fileSize = File::size($filePath);
            // If file is less than 10MB, it's likely a database backup
            return $fileSize < (10 * 1024 * 1024);
        }
        return false;
    }

    /**
     * Delete a specific backup file
     */
    public function delete($filename)
    {
        try {
            $backupPath = base_path('backup/' . config('backup.backup.name', 'laravel-backup'));
            $filePath = $backupPath . DIRECTORY_SEPARATOR . $filename;

            if (!File::exists($filePath)) {
                return response()->json(['success' => false, 'error' => 'Backup file not found.'], 404);
            }

            File::delete($filePath);

            return response()->json(['success' => true, 'message' => 'Backup deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to delete backup: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Create full backup (files + database)
     */
    public function createFull(Request $request)
    {
        try {
            set_time_limit(600); // 10 minutes for full backup
            ini_set('memory_limit', '1G');

            $exitCode = Artisan::call('backup:run');

            if ($exitCode !== 0) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Full backup failed with exit code: ' . $exitCode]);
                }
                return back()->with('error', 'Full backup failed with exit code: ' . $exitCode);
            }

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Full backup completed successfully']);
            }
            return back()->with('success', 'Full backup completed successfully');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Full backup failed: ' . $e->getMessage()]);
            }
            return back()->with('error', 'Full backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Clean old backups
     */
    public function clean(Request $request)
    {
        try {
            $exitCode = Artisan::call('backup:clean');

            if ($exitCode !== 0) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Backup cleanup failed with exit code: ' . $exitCode]);
                }
                return back()->with('error', 'Backup cleanup failed with exit code: ' . $exitCode);
            }

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Old backups cleaned successfully']);
            }
            return back()->with('success', 'Old backups cleaned successfully');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Backup cleanup failed: ' . $e->getMessage()]);
            }
            return back()->with('error', 'Backup cleanup failed: ' . $e->getMessage());
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($size, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $size >= 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }

        return round($size, $precision) . ' ' . $units[$i];
    }
}
