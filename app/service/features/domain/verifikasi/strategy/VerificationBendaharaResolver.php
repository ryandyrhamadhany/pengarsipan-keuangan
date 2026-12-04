<?php

namespace App\service\features\domain\verifikasi\strategy;

use App\Models\BudgetSubmission;
use App\Models\User;
use App\service\features\handler\ChecklistBuilder;
use App\service\features\handler\PDFProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class VerificationBendaharaResolver extends VerificationResolver
{
    private $pdf;
    private $checklist;

    private $path = null;
    private $nominal = 0;
    private $kuitansi = null;
    private $nospby = null;

    private $paymentMethod = null;
    private $fundingSource = null;
    private $cabinet = null;

    public function __construct(PDFProcessor $procesor, ChecklistBuilder $check)
    {
        $this->pdf = $procesor;
        $this->checklist = $check;
    }


    public function setSubmission(string $id): void
    {
        $this->submission = BudgetSubmission::with('user')->with('revenue_officer')->findOrFail($id);
    }

    public function setVerificator(string $id, User $authid): bool
    {
        $affected = BudgetSubmission::where('id', $id)
            ->where(function ($query) use ($authid) {
                $query->whereNull('revenue_officer_id')
                    ->orWhere('revenue_officer_id', $authid->id);
            })
            ->update([
                'revenue_officer_id' => $authid->id,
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
        // simpan file pengajuan baru yang sudah ttd
        $file = $request->File('file_pengajuan');
        $this->path = $this->pdf->updatePDF($this->submission, $file);
        // Log::info('File pengajuan berhasil diperbarui untuk pengajuan ID: ' . $this->submission->id . '. Path baru: ' . $this->path);

        // set nominal yang dibayarkan
        $this->nominal = $request->biaya;

        // set nomor kuitansi
        $this->kuitansi = $request->kuitansi;
        $this->checklist->setNoKuitansi($this->kuitansi, $this->submission);

        // set nomor spby
        $this->nospby = $request->nospby;

        // set data arsip
        $this->paymentMethod = $request->payment_method;
        $this->fundingSource = $request->funding_source;
        $this->cabinet = $request->cabinet_id;

        $this->isComplete = true;
        $this->isVerify = true;
        return $this;
    }
    public function addWatermark(): self
    {
        if (Storage::disk('private')->exists($this->path)) {
            $noKuitansi = $this->submission->user->role . ' ' . $this->kuitansi;
            $this->addWatermarkWithKuitansiToPdf($this->path, $noKuitansi);
            $this->isMarked = true;
        }
        return $this;
    }
    public function updateSubmission(Request $request): self
    {
        $this->submission->update([
            'revenue_officer_id' => $this->verificator->id,
            'path_file_submission' => $this->path,
            'assigned_payment_method' => $this->paymentMethod,
            'assigned_funding_source' => $this->fundingSource,
            'is_marked' => $this->isMarked,
            // 'is_archive'   => $this->isArchive,
            'nominal' => $this->nominal,
            // 'digital_archive_id' => $this->digital->id,
        ]);
        return $this;
    }

    private function addWatermarkWithKuitansiToPdf(string $filePath, string $kuitansi)
    {
        if (!Storage::disk('private')->exists($filePath)) {
            Log::error('File PDF tidak ditemukan: ' . $filePath);
            throw new \Exception('File PDF tidak ditemukan');
        }

        $fullPath = Storage::disk('private')->path($filePath);

        // --- PROSES GHOSTSCRIPT (START) ---
        $tempFixedPath = $fullPath . '_fixed.pdf';
        $gsBinary = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'gswin64c' : 'gs';

        // Gunakan command yang sama agar coretan tetap muncul
        $command = "{$gsBinary} -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH " .
            "-dPreserveAnnots=false " .
            "-dShowAnnots=true " .
            "-dPDFSETTINGS=/prepress " .
            "-sOutputFile=" . escapeshellarg($tempFixedPath) . " " .
            escapeshellarg($fullPath) . " 2>&1";

        $output = shell_exec($command);

        if (file_exists($tempFixedPath)) {
            rename($tempFixedPath, $fullPath);
        } else {
            Log::error("Ghostscript Gagal. Output: " . $output);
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

            // === GARIS MERAH SOLID DI KIRI ===
            // $mpdf->SetAlpha(0.5);
            // $mpdf->SetDrawColor(255, 0, 0);
            // $mpdf->SetLineWidth(0.5);
            // $mpdf->Line(5, 0, 5, $size['height']);
            // $mpdf->SetAlpha(1);

            // === NOMOR KUITANSI VERTIKAL BERULANG (90° ROTASI) DI ATAS GARIS MERAH ===
            $xKuitansi = 5; // Tepat di posisi garis merah (ditimpa)
            $yStart = 10;   // Mulai dari atas
            $spacing = 30;  // Jarak antar teks kuitansi (dalam mm)

            $mpdf->SetFont('Arial', 'B', 4); // Lebih kecil (dari 10 jadi 8)
            $mpdf->SetTextColor(0, 0, 0); // Hitam (dari merah jadi hitam)
            $mpdf->SetAlpha(0.8); // Opacity 80% (dari 0.7 jadi 0.8)

            // Hitung berapa kali perlu diulang berdasarkan tinggi halaman
            $repeatCount = ceil(($size['height'] - $yStart) / $spacing);

            for ($i = 0; $i < $repeatCount; $i++) {
                $yPosition = $yStart + ($i * $spacing);

                // Pastikan tidak melebihi tinggi halaman
                if ($yPosition > $size['height']) {
                    break;
                }

                // Rotate text 90 derajat
                $mpdf->Rotate(90, $xKuitansi, $yPosition);
                $mpdf->SetXY($xKuitansi, $yPosition);
                $mpdf->Cell(0, 0, $kuitansi, 0, 0, 'L');
                $mpdf->Rotate(0); // Reset rotation
            }

            $mpdf->SetAlpha(1);
            $mpdf->SetTextColor(0, 0, 0); // Reset warna
        }

        $mpdf->Output($fullPath, 'F');

        Log::info('Watermark dengan kuitansi PDF berhasil: ' . $filePath . ' | Kuitansi: ' . $kuitansi);
    }

    // ===============================================================================

    public function getPath(): string
    {
        return $this->path;
    }
    public function getNominal(): int
    {
        return $this->nominal;
    }
    public function getKuitansi(): string
    {
        return $this->kuitansi;
    }
    public function getNoSPBY(): string
    {
        return $this->nospby;
    }
    // ---------------------------------

    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }
    public function getFundingResource(): string
    {
        return $this->fundingSource;
    }
    public function getCabinet(): string
    {
        return $this->cabinet;
    }
}
