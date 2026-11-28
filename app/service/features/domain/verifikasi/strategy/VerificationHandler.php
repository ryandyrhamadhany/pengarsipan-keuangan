<?php

namespace App\service\features\handler\verification_handler;

use App\Models\BudgetSubmission;
use App\service\features\handler\ChecklistBuilder;
use App\service\features\handler\PDFProcessor;
use Illuminate\Http\Request;
use Log;

abstract class VerificationHandler
{
    public $verificator;
    public $submission = null;

    public string $isComplete;
    public bool $isVerify;
    public bool $isReturn;
    public bool $isMarked;
    public bool $isArchive;

    public $checklistFactory;
    public $pdfHandler;

    public function __construct(PDFProcessor $pdf, ChecklistBuilder $checklist)
    {
        $this->pdfHandler = $pdf;
        $this->checklistFactory = $checklist;
    }

    public function setSubmission(string $id): void
    {
        Log::info('Berhasil set pengajuan');
        $this->submission = BudgetSubmission::with('user')->with('finance_officer')->findOrFail($id);
    }

    public abstract function setVerificator(string $id, $authid): bool;
    public abstract function verifySubmission(): void;
    public abstract function addWatermark(): void;
    public abstract function updateSubmission(): void;

    public function clear(): void
    {
        $this->verificator = null;
        $this->submission = null;

        $this->isComplete = '';
        $this->isVerify = false;
        $this->isMarked = false;
        $this->isReturn = false;
        $this->isArchive = false;

        $this->checklistFactory = null;
        $this->pdfHandler = null;
    }

    // public abstract function createDigitalArchive(): bool;
}
