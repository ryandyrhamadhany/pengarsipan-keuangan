<?php

namespace App\service\user;

use App\Models\BudgetSubmission;
use App\service\features\handler\ChecklistBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    private $checklist;

    public function __construct(ChecklistBuilder $check)
    {
        $this->checklist = $check;
    }

    public function getReturnSubmits(int $id): Collection
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->where('is_return', 1)
            ->get();
    }

    public function getReturnSubmitsPaginate(int $id): ?Builder
    {
        return BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->where('is_return', 1)
            ->latest();
    }

    public function getInvalidItems(Collection $submissions): array
    {
        $result = [];
        foreach ($submissions as $submit) {
            $result[] = $this->checklist->getInvalidRuleFromSubmit($submit);
        }
        return $result;
    }

    public function getTotalSpentBudget(int $id)
    {
        $submit = BudgetSubmission::with('user')
            ->where('user_id', $id)
            ->where('is_archive', 1)
            ->whereYear('updated_at', now()->year)
            ->get();

        $total = 0;
        foreach ($submit as $sub) {
            $total += $sub->nominal;
        }
        return number_format($total, 0, ',', '.');
    }
}
