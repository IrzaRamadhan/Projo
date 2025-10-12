<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AssetFileService
{
    private const UPLOAD_PATH = 'images/lampiran_aset';

    /**
     * Handle file upload for asset
     */
    public function uploadFile(UploadedFile $file): string
    {
        $filename = time() . '_' . $this->sanitizeFilename($file->getClientOriginalName());
        return $file->storeAs(self::UPLOAD_PATH, $filename, 'public');
    }

    /**
     * Delete asset file
     */
    public function deleteFile(?string $filePath): bool
    {
        if (!$filePath) {
            return true;
        }

        try {
            if (Storage::disk('public')->exists($filePath)) {
                return Storage::disk('public')->delete($filePath);
            }
            return true;
        } catch (\Exception $e) {
            Log::warning('Failed to delete asset file: ' . $e->getMessage(), ['file_path' => $filePath]);
            return false;
        }
    }

    /**
     * Replace existing file with new one
     */
    public function replaceFile(?string $oldFilePath, UploadedFile $newFile): string
    {
        $newPath = $this->uploadFile($newFile);
        
        if ($oldFilePath) {
            $this->deleteFile($oldFilePath);
        }
        
        return $newPath;
    }

    /**
     * Sanitize filename to prevent security issues
     */
    private function sanitizeFilename(string $filename): string
    {
        // Remove dangerous characters and limit length
        $sanitized = preg_replace('/[^a-zA-Z0-9.-]/', '_', $filename);
        return substr($sanitized, 0, 100);
    }

    /**
     * Get file URL for display
     */
    public function getFileUrl(?string $filePath): ?string
    {
        if (!$filePath) {
            return null;
        }

        return asset('storage/' . $filePath);
    }

    /**
     * Check if file exists
     */
    public function fileExists(?string $filePath): bool
    {
        if (!$filePath) {
            return false;
        }

        return Storage::disk('public')->exists($filePath);
    }
}