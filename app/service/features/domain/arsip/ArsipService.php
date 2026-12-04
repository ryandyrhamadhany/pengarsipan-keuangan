<?php

namespace App\service\features\domain\arsip;

use App\Models\Category;
use App\Models\DigitalArchive;
use App\Models\FundingSource;
use App\Models\PaymentMethod;
use App\service\features\domain\verifikasi\strategy\VerificationBendaharaResolver;
use App\service\features\handler\PDFProcessor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Log;

class ArsipService
{
    private $pdf;

    public function __construct(PDFProcessor $procesor)
    {
        $this->pdf = $procesor;
    }

    public function createDigitalArsipByVerifySubmit(VerificationBendaharaResolver $result): bool
    {
        // Log::info('Membuat arsip digital untuk pengajuan ID: ' . $result->submission->id);
        $payment = PaymentMethod::findOrFail($result->getPaymentMethod());
        $funding = FundingSource::findOrFail($result->getFundingResource());
        $year = now()->year;

        // ========== CARI CATEGORY ==========
        $category = Category::with('payment_method')->with('funding_source')
            ->where('cabinet_id', $result->getCabinet())
            ->where('year', $year)
            ->whereRelation('payment_method', 'id', $payment->id)
            ->whereRelation('funding_source', 'id', $funding->id)
            ->first();

        $idcategory = $category?->id;
        // Log::info('Kategori arsip ditemukan: ' . ($idcategory ?? 'Tidak ditemukan') . ' untuk kombinasi: Cabinet ID ' . $result->getCabinet() . ', Payment Method ID ' . $payment->id . ', Funding Source ID ' . $funding->id . ', Year ' . $year);

        // ========== VALIDASI ==========
        if (!$idcategory) {
            // Log::error('Kategori arsip tidak ditemukan untuk kombinasi: Cabinet ID ' . $result->getCabinet() . ', Payment Method ID ' . $payment->id . ', Funding Source ID ' . $funding->id . ', Year ' . $year);
            return false;
        }

        $newPath = $this->pdf->createArchivePDF($result->getPath());
        if (!$newPath) {
            // Log::error('Gagal membuat arsip PDF untuk pengajuan ID: ' . $result->submission->id);
            return false;
        }

        $digital = DigitalArchive::create([
            'category_id' => $idcategory,
            'archive_name' => $result->submission->budget_submission_name,
            'from_division' => $result->submission->user->role,
            'submiter_name' => $result->submission->user->name,
            'finance_officer_name' => $result->submission->finance_officer->name,
            'revenue_officer_name' => $result->verificator->name,
            'file_path_archive' => $newPath,
            'archive_code' => $result->getKuitansi(),
            'nominal' => $result->getNominal(),
            'archive_by' => $result->verificator->name,
            'disposal_date' => Carbon::now()->addYear(5),
            'no_spby' => $result->getNoSPBY(),
        ]);
        // Log::info('Arsip digital berhasil dibuat dengan ID: ' . $digital->id . ' untuk pengajuan ID: ' . $result->submission->id);

        $result->isArchive = true;

        $result->submission->update([
            'is_archive'   => $result->isArchive,
            'digital_archive_id' => $digital->id,
        ]);

        return true;
    }

    public function createDigitalArsipBySelf(Request $result): bool
    {
        return true;
    }
}
