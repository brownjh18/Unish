<?php

namespace App\Services;

class OfficeToPdfConverter
{
    /**
     * Convert an Office document (Word / Excel / PowerPoint) to PDF using
     * Microsoft Office COM automation available on Windows hosts.
     */
    public static function convert(string $sourcePath, string $targetPath): bool
    {
        if (! is_file($sourcePath)) {
            return false;
        }

        $script = base_path('scripts/office-to-pdf.ps1');

        if (! is_file($script)) {
            return false;
        }

        $targetDir = dirname($targetPath);

        if (! is_dir($targetDir) && ! @mkdir($targetDir, 0775, true) && ! is_dir($targetDir)) {
            return false;
        }

        $command = sprintf(
            'powershell -NoProfile -NonInteractive -ExecutionPolicy Bypass -File %s -Source %s -Target %s 2>&1',
            escapeshellarg($script),
            escapeshellarg($sourcePath),
            escapeshellarg($targetPath)
        );

        $output = [];
        $exitCode = 1;

        @exec($command, $output, $exitCode);

        return is_file($targetPath) && filesize($targetPath) > 0;
    }
}
