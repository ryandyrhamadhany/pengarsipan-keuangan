<?php

namespace App\service\keuangan;

use App\Models\BudgetSubmission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class KeuanganService
{
    public function getRepairSubmit(string $id): Builder
    {
        return BudgetSubmission::with('user')->with('finance_officer')
            ->where('finance_officers_id', $id)
            ->where('requirements_status', 'Belum Lengkap')
            ->where('verification_status', 0)
            ->where('is_return', 0)
            ->latest();
    }

    public function getReturnSubmit(string $id): Builder
    {
        return BudgetSubmission::with('user')->with('finance_officer')
            ->where('finance_officers_id', $id)
            ->where('is_return', 1)
            ->latest();
    }

    public function getNewSubmit(string $id): Builder
    {
        return BudgetSubmission::with('user')->with('finance_officer')
            ->latest();
    }
}
