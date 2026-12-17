<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\BudgetSubmission;
use App\Models\Pengajuan;
use App\service\features\domain\verifikasi\VerificationMetricService;
use App\service\features\domain\verifikasi\VerificationService;
use App\service\keuangan\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KeuanganController extends Controller
{
    public function __construct(
        protected VerificationMetricService $metric,
        protected KeuanganService $service,
    ) {}

    public function index(Request $request)
    {
        $id = Auth::user()->id;

        $item_is_repair = $this->service->getRepairSubmit($id)->paginate(5, ["*"], 'repair_item');
        $item_is_return = $this->service->getReturnSubmit($id)->paginate(5, ["*"], 'return_item');
        $item_new = $this->service->getNewSubmit($id)->paginate(5, ["*"], 'new_item');

        $rekapRole = BudgetSubmission::with('user')->join('users', 'budget_submissions.user_id', '=', 'users.id')
            ->select(
                'users.role as role',
                DB::raw('COUNT(budget_submissions.id) as total')
            )
            ->groupBy('users.role')
            ->get();

        // Pisahkan ke dalam dua variabel array untuk Chart.js
        $role = $rekapRole->pluck('role');
        $total = $rekapRole->pluck('total');

        // ================= STATISTIK =================
        $repair = $this->metric->getCountSubmitIsRepair($id);
        $return = $this->metric->getCountSubmitIsReturn($id);
        $not_verify = $this->metric->getCountIsNotVerify($id);
        $is_verify = $this->metric->getCountIsVerifyThisMount($id);

        return view('keuangan.dashboard', compact(
            'item_is_repair',
            'item_is_return',
            'item_new',
            'repair',
            'return',
            'not_verify',
            'is_verify',
            'role',
            'total',
        ));
    }

    // public function search_pengajuan(Request $request) // tidak dipakai lagi
    // {
    //     if ($request->filled('start_date') && $request->filled('end_date')) {
    //         $submit = BudgetSubmission::with('user')
    //             ->where('budget_submission_name', 'LIKE', '%' . $request->search . '%')
    //             ->whereBetween('updated_at', [$request->start_date, $request->end_date])
    //             ->latest()->get();
    //     } else {
    //         $submit = BudgetSubmission::with('user')
    //             ->where('budget_submission_name', 'LIKE', '%' . $request->search . '%')
    //             // ->whereBetween('updated_at', [$request->start_date, $request->end_date])
    //             ->latest()->get();
    //     }
    //     return view('keuangan.search.search_result', compact('submit'));
    // }

    // public function report(Request $request) // tidak dipakai lagi
    // {
    //     if (isset($request->from_date) && isset($request->target_date)) {
    //         $submission = BudgetSubmission::with('user')->whereBetween('updated_at', [$request->from_date, $request->target_date])->paginate(10, ['*'], 'submit_result_filter');
    //         return view('keuangan.report.report', compact('submission'));
    //     }
    //     $submission = BudgetSubmission::with('user')->paginate(10, ['*'], 'result_no_filter');
    //     return view('keuangan.report.report', compact('submission'));
    // }
}
