<?php

namespace App\service\features\domain\verifikasi;

use App\Models\BudgetSubmission;
use Illuminate\Database\Eloquent\Collection;

class VerificationMetricService
{

    public function getCountSubmitIsRepair(string $id): int
    {
        return BudgetSubmission::with('finance_officer')
            ->where('finance_officers_id', $id)
            ->where('requirements_status', 'Belum Lengkap')
            ->where('verification_status', 0)
            ->count();
    }

    public function getCountSubmitIsReturn(string $id): int
    {
        return BudgetSubmission::with('finance_officer')
            ->where('finance_officers_id', $id)
            ->where('is_return', 1)
            ->count();
    }

    public function getCountIsNotVerify(string $id): int
    {
        return BudgetSubmission::with('finance_officer')
            ->where('finance_officers_id', $id)
            ->where('verification_status', 0)
            ->count();
    }

    public function getCountIsVerifyThisMount(string $id): int
    {
        return BudgetSubmission::with('finance_officer')
            ->where('finance_officers_id', $id)
            ->where('verification_status', 1)
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();
    }
}
