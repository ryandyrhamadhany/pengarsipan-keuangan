<?php

namespace App\service\features\domain\pengajuan;

use App\Models\BudgetSubmission;

class SubmissionMetricService
{
    public function getCountAllSubmit(int $id): int
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->count();
    }
    public function getSubmitCountByMounth(int $id): int
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();
    }

    public function getSubmitWaitingVerifyCount(int $id): int
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->where('verification_status', 0)
            ->where('is_return', 0)
            ->count();
    }

    public function getSubmitNeedFixCount(int $id): int
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->where('is_return', 1)
            ->count();
    }

    public function getSubmitIsDone(int $id): int
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->where('is_archive', 1)
            ->count();
    }
}
