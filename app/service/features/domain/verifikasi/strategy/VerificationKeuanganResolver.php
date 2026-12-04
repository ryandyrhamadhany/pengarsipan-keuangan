<?php

namespace App\service\features\domain\verifikasi\strategy;

use App\Models\BudgetSubmission;
use App\Models\User;
use App\service\features\handler\ChecklistBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class VerificationKeuanganResolver extends VerificationResolver
{
    private $checklistBuilder = null;

    public function __construct(ChecklistBuilder $checklist)
    {
        $this->checklistBuilder = $checklist;
    }

    public function setSubmission(string $id): void
    {
        $this->submission = BudgetSubmission::with('user')->with('finance_officer')->findOrFail($id);
    }

    public function setVerificator(string $id, User $authid): bool
    {
        // 1. Eksekusi Atomic Update (MySQL otomatis mengunci row ini secara mutlak)
        $affected = BudgetSubmission::where('id', $id)
            ->where(function ($query) use ($authid) {
                $query->whereNull('finance_officers_id')
                    ->orWhere('finance_officers_id', $authid->id);
            })
            ->update([
                'finance_officers_id' => $authid->id,
            ]);

        // Jika 0, berarti data sudah dikunci/diisi oleh petugas keuangan lain
        if ($affected === 0) {
            return false;
        }

        // 2. Set $this->submission beserta relasinya setelah berhasil update
        $this->setSubmission($id);
        $this->verificator = $authid;

        // Log::info('Berhasil set Verificator Keuangan');
        return true;
    }

    public function resolveVerify(Request $request): self
    {
        $this->checklistBuilder->setValueChecklist($this->submission, $request);

        $valueADA = $this->checklistBuilder->getValue('D', $this->submission);
        $valueADAtidakperlu = $this->checklistBuilder->getValue('F', $this->submission);
        $valueLengkap = $this->checklistBuilder->getValue('G', $this->submission);

        for ($i = 0; $i < count($valueADA); $i++) {

            $valueADAget = $valueADA[$i];
            $valueADAtidakperluget = $valueADAtidakperlu[$i];
            $valueLengkapget = $valueLengkap[$i];

            if ($valueADAtidakperluget === 'Y') {
                $this->isComplete = 'Lengkap';
                $this->isVerify = true;
                $this->isReturn = false;
                $this->isMarked = false;
            } else {
                if ($valueADAget === '' || $valueADAget === null) {
                    $this->isComplete = 'Belum Lengkap';
                    $this->isVerify = false;
                    $this->isReturn = true;
                    $this->isMarked = false;
                    break;
                }
                if ($valueLengkapget === '' || $valueLengkapget === null) {
                    $this->isComplete = 'Belum Lengkap';
                    $this->isVerify = false;
                    $this->isReturn = true;
                    $this->isMarked = false;
                    break;
                }
            }
            $this->isComplete = 'Lengkap';
            $this->isVerify = true;
            $this->isReturn = false;
            $this->isMarked = false;
        }
        return $this;
    }

    public function addWatermark(): self
    {
        if (
            $this->submission->path_file_submission &&
            Storage::disk('private')->exists($this->submission->path_file_submission) &&
            $this->isComplete == 'Lengkap' &&
            $this->isVerify &&
            !$this->isReturn
            // $is_marked
        ) {
            $sourcePath = $this->submission->path_file_submission;
            // === TAMBAH WATERMARK ===
            $this->addWatermarkToPdf($sourcePath);

            // $sendername = $pengajuan->user->role;
            // $senderemail = $pengajuan->user->role;
            // $senderdivisi = $pengajuan->user->role;
            // $senderverifikator = $pengajuan->finance_officer->name;
            // $senderverifikatoremail = $pengajuan->finance_officer->email;

            // $bendahara = User::where('role', 'Bendahara')->get();

            // FacadesNotification::send($bendahara, new BudgetSubmitToBendaharaNotification($sendername, $senderemail, $senderdivisi, $senderverifikator, $senderverifikatoremail));
        } else {
            // $senderverifikator = $pengajuan->finance_officer->name;
            // $senderverifikatoremail = $pengajuan->finance_officer->email;
            // $userPengajuan = User::where('id', $pengajuan->user_id)->where('name', $pengajuan->user->name)->where('email', $pengajuan->user->email);
            // FacadesNotification::send($userPengajuan, new BudgetSubmitToReturnNotification($senderverifikator, $senderverifikatoremail));
        }
        return $this;
    }
    public function updateSubmission(Request $request): self
    {
        $this->submission->update([
            'finance_officers_id' => $this->verificator->id,
            'message' => $request->catatan,
            'requirements_status' => $this->isComplete,
            'verification_status' => $this->isVerify,
            'is_marked' => $this->isMarked,
            'is_return' => $this->isReturn,
        ]);
        return $this;
    }

    private function addWatermarkToPdf(string $filePath)
    {
        if (!Storage::disk('private')->exists($filePath)) {
            Log::error('File PDF tidak ditemukan: ' . $filePath);
            throw new \Exception('File PDF tidak ditemukan');
        }

        $fullPath = Storage::disk('private')->path($filePath);

        // --- PROSES GHOSTSCRIPT (START) ---
        $tempFixedPath = $fullPath . '_fixed.pdf';
        $gsBinary = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'gswin64c' : 'gs';

        // Command Flattening: Menyatukan coretan/TTD agar tidak hilang saat versi turun
        $command = "{$gsBinary} -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH " .
            "-dPreserveAnnots=false " .    // Meratakan coretan ke background
            "-dShowAnnots=true " .         // Tampilkan coretan sebelum diratakan
            "-dPDFSETTINGS=/prepress " .   // Kualitas tinggi untuk TTD
            "-sOutputFile=" . escapeshellarg($tempFixedPath) . " " .
            escapeshellarg($fullPath) . " 2>&1";

        $output = shell_exec($command);

        if (file_exists($tempFixedPath)) {
            rename($tempFixedPath, $fullPath);
            Log::info("Ghostscript Berhasil meratakan layer & merubah versi ke 1.4");
        } else {
            Log::error("Ghostscript Gagal. Output: " . $output);
            throw new \Exception("Gagal memproses PDF: " . $output);
        }
        // --- PROSES GHOSTSCRIPT (END) ---

        $mpdf = new Mpdf([
            'tempDir' => storage_path('app/mpdf'),
        ]);

        // === LOAD FILE PDF ASLI ===
        $pageCount = $mpdf->SetSourceFile($fullPath);


        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

            $tplId = $mpdf->ImportPage($pageNo);
            $size  = $mpdf->getTemplateSize($tplId);

            $mpdf->AddPageByArray([
                'orientation' => $size['orientation'],
                'width'       => $size['width'],
                'height'      => $size['height'],
            ]);

            $mpdf->UseTemplate($tplId);

            // === GARIS MERAH SOLID DI KIRI (LEBIH TIPIS + OPACITY 50%) ===
            $mpdf->SetAlpha(0.5); // Opacity 50%
            $mpdf->SetDrawColor(255, 0, 0); // Merah
            $mpdf->SetLineWidth(0.5); // Lebih tipis (dari 2 jadi 0.5)
            $mpdf->Line(5, 0, 5, $size['height']);
            $mpdf->SetAlpha(1); // Reset opacity

            // === WATERMARK GAMBAR (60% HALAMAN, CENTER, OPACITY 50%) ===
            $watermarkPath = storage_path('app/public/images/watermark.png');

            if (file_exists($watermarkPath)) {

                [$imgW, $imgH] = getimagesize($watermarkPath);
                $imgRatio = $imgW / $imgH;

                // Target maksimum 60% halaman (dari 80% jadi 60%)
                $maxW = $size['width'] * 0.6;
                $maxH = $size['height'] * 0.6;

                // Hitung ukuran dengan menjaga rasio
                if ($maxW / $maxH > $imgRatio) {
                    // tinggi pembatas
                    $wmHeight = $maxH;
                    $wmWidth  = $wmHeight * $imgRatio;
                } else {
                    // lebar pembatas
                    $wmWidth  = $maxW;
                    $wmHeight = $wmWidth / $imgRatio;
                }

                // Center posisi
                $x = ($size['width']  - $wmWidth)  / 2;
                $y = ($size['height'] - $wmHeight) / 2;

                $mpdf->SetAlpha(0.2); // Opacity 50% (dari 0.2 jadi 0.5)
                $mpdf->Image($watermarkPath, $x, $y, $wmWidth, $wmHeight);
                $mpdf->SetAlpha(1); // Reset opacity
            }
        }

        $mpdf->Output($fullPath, 'F');

        Log::info('Watermark PDF berhasil: ' . $filePath);
    }
}
