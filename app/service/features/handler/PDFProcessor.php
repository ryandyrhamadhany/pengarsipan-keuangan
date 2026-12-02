<?php

namespace App\service\features\handler;

use App\Models\BudgetSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PDFProcessor
{
    private string $directory = 'private';

    public function savePDF(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        $filename = $this->generateName($file->getClientOriginalName());
        return $file->storeAs('pengajuan', $filename, $this->directory);
    }

    public function updatePDF(BudgetSubmission $budgetSubmission, ?UploadedFile $file): ?string
    {
        // return $path;
        if (! $file) {
            // Log::info('Tidak ada file baru yang diunggah untuk pengajuan ID: ' . $budgetSubmission->id . '. Menggunakan file lama.');
            return $budgetSubmission->path_file_submission;
        }

        // 1. Hapus file lama HANYA jika ada di storage
        if (
            $budgetSubmission->path_file_submission &&
            Storage::disk('private')->exists($budgetSubmission->path_file_submission)
        ) {
            Storage::disk('private')->delete($budgetSubmission->path_file_submission);
        } else {
            return null;
        }

        // 2. Upload file baru (selalu dieksekusi selama $file ada)
        $fileName = $this->generateName($file->getClientOriginalName());

        // Log::info('Mengunggah file baru untuk pengajuan ID: ' . $budgetSubmission->id . '. Nama file: ' . $fileName);
        return $file->storeAs('pengajuan', $fileName, $this->directory);
    }

    public function createArchivePDF(string $path): ?string
    {
        if (!Storage::disk('private')->exists($path)) {
            Log::error('File pengajuan tidak ditemukan: ' . $path);
            return null;
        }
        $newPath = 'archive/' . basename($path); // buat sistem pembuatan nama baru 
        Storage::disk('private')->copy($path, $newPath);
        Log::info('File pengajuan berhasil disalin ke folder arsip: ' . $newPath);
        return $newPath;
    }

    public function getFileSize(string $path): string
    {
        $bytes = Storage::disk($this->directory)->size($path);

        if ($bytes >= 1048576) {
            $size = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $size = number_format($bytes / 1024, 2) . ' KB';
        } else {
            $size = $bytes . ' B';
        }

        return $size;
    }

    public function getPath(string $path): string
    {
        return Storage::disk('private')->path($path);
    }

    private function generateName(string $filename): string
    {
        return time() . '_' . $filename;
    }
}
