<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BudgetSubmission;
use App\Models\Pengajuan;
use App\service\features\domain\pengajuan\SubmissionMetricService;
use App\service\features\domain\pengajuan\SubmissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class UserController extends Controller
{

    public function __construct(
        protected SubmissionService $service,
        protected SubmissionMetricService $metric
    ) {}

    public function index() // dashboard pengajuan
    {
        $userId = Auth::id();

        $all_submit = $this->metric->getCountAllSubmit($userId);
        $belum_lengkap = $this->metric->getSubmitNeedFixCount($userId);
        $belum_diverifikasi = $this->metric->getSubmitWaitingVerifyCount($userId);
        $selesai = $this->metric->getSubmitIsDone($userId);

        // BudgetSubmission TERBARU
        $submission_new = BudgetSubmission::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->paginate(5, ['*'], 'new_submit');

        return view('user.dashboard', compact(
            'all_submit',
            'belum_lengkap',
            'belum_diverifikasi',
            'selesai',
            'submission_new',
        ));
    }

    public function worklist()
    {
        $user = Auth::user();

        $proses_submissions = BudgetSubmission::with('user')
            ->where('user_id', Auth::id())
            ->where('requirements_status', 'Belum Lengkap')
            ->where('verification_status', 0)
            ->get();

        // $service = new SubmissionService();
        $all_submissions = $this->service->getAllSubmissions($user->id)->paginate(10, ['*'], 'all_submit');

        $archive_submit = BudgetSubmission::with('user')
            ->where('user_id', Auth::id())
            ->where('is_archive', 1)
            ->paginate(10, ['*'], 'archive_submit');

        return view('user.monitoring', compact('proses_submissions', 'all_submissions', 'archive_submit'));
    }

    // public function report(Request $request) // tidak dipakai lagi
    // {
    //     if (isset($request->from_date) && isset($request->target_date)) {
    //         $submission = BudgetSubmission::with('user')->where('user_id', Auth::id())->whereBetween('updated_at', [$request->from_date, $request->target_date])->paginate(10, ['*'], 'submit_result_filter');
    //         return view('user.report.report', compact('submission'));
    //     }
    //     $submission = BudgetSubmission::with('user')->where('user_id', Auth::id())->paginate(10, ['*'], 'result_no_filter');
    //     return view('user.report.report', compact('submission'));
    // }


}