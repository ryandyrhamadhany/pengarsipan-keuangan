<?php

namespace App\service\features\domain\verifikasi\strategy;

// wajib singleton

use App\Models\User;
use Illuminate\Http\Request;

abstract class VerificationResolver
{
    public $verificator;
    public $submission = null;

    public string $isComplete;
    public bool $isVerify;
    public bool $isReturn;
    public bool $isMarked;
    public bool $isArchive;

    public abstract function setSubmission(string $id): void;
    public abstract function setVerificator(string $id, User $authid): bool;
    public abstract function resolveVerify(Request $request): self;
    public abstract function addWatermark(): self;
    public abstract function updateSubmission(Request $request): self;

    public function clear(): void
    {
        $this->verificator = null;
        $this->submission = null;

        $this->isComplete = '';
        $this->isVerify = false;
        $this->isMarked = false;
        $this->isReturn = false;
        $this->isArchive = false;

        // $this->checklistFactory = null;
        // $this->pdfHandler = null;
    }
}
