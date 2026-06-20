<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\EvaluationScore;
use App\Models\Submission;
use App\Models\SubmissionEvaluation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    protected function currentUser(): ?User
    {
        return auth()->user();
    }

    public function index()
    {
        $user = $this->currentUser();

        $submissionQuery = Submission::query();
        if ($user && $user->roleValue() === UserRole::Ptj->value) {
            $submissionQuery->where('user_id', $user->id);
        }

        $submissions = $submissionQuery->with('evaluationScores')->get();

        $statusCounts = $submissions->groupBy('status')->map->count();
        $evaluationCount = EvaluationScore::count();

        return view('dashboard', [
            'user' => $user,
            'submissionCount' => $submissions->count(),
            'statusCounts' => $statusCounts,
            'evaluationCount' => $evaluationCount,
            'recentSubmissions' => $submissions->take(5),
        ]);
    }

    public function resultsSummary(Request $request)
    {
        $user = $this->currentUser();

        $year = $request->query('year');
        $faculty = $request->query('faculty');
        $filterErrors = collect();

        if ($request->has('year') && (!is_string($year) || !preg_match('/^\d{4}$/', $year))) {
            $filterErrors->push('Please select a valid filter option');
        }

        $query = SubmissionEvaluation::query()
            ->with(['submission', 'evaluator'])
            ->where('status', 'submitted')
            ->whereHas('submission', function ($submissionQuery) use ($user, $faculty) {
                if ($user && $user->roleValue() === UserRole::Ptj->value) {
                    $submissionQuery->where('user_id', $user->id);
                }

                if (is_string($faculty) && $faculty !== '') {
                    $submissionQuery->where('ptj_name', 'like', '%' . $faculty . '%');
                }
            });

        if ($filterErrors->isEmpty() && is_string($year) && $year !== '') {
            $query->whereYear('submitted_at', $year);
        }

        $evaluations = $filterErrors->isEmpty()
            ? $query->latest('submitted_at')->get()
            : collect();

        $availableYears = SubmissionEvaluation::query()
            ->where('status', 'submitted')
            ->whereNotNull('submitted_at')
            ->pluck('submitted_at')
            ->map(fn ($submittedAt) => $submittedAt?->format('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $availableFaculties = Submission::query()
            ->whereNotNull('ptj_name')
            ->orderBy('ptj_name')
            ->pluck('ptj_name')
            ->unique()
            ->values();

        $maxScore = (float) $evaluations->sum(fn ($evaluation) => (float) $evaluation->max_score);
        $totalScore = (float) $evaluations->sum(fn ($evaluation) => (float) $evaluation->total_score);

        return view('results.summary', [
            'evaluations' => $evaluations,
            'filters' => [
                'year' => $year,
                'faculty' => $faculty,
            ],
            'availableYears' => $availableYears,
            'availableFaculties' => $availableFaculties,
            'filterErrors' => $filterErrors,
            'summary' => [
                'count' => $evaluations->count(),
                'total_score' => $totalScore,
                'max_score' => $maxScore,
                'average_percent' => $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 2) : 0,
            ],
        ]);
    }

    public function generateReportForm(Request $request)
    {
        $year = $request->query('year');
        $format = $request->query('format', 'pdf');

        if ($request->has('year') && (!is_string($year) || !preg_match('/^\d{4}$/', $year))) {
            return view('reports.generate', [
                'filters' => ['year' => $year, 'format' => $format],
                'availableYears' => $this->availableResultYears(),
                'preparedCount' => 0,
                'filterError' => 'Please select a valid filter option',
            ]);
        }

        $preparedCount = $this->resultReportQuery(is_string($year) && $year !== '' ? $year : null)->count();

        return view('reports.generate', [
            'filters' => ['year' => $year, 'format' => $format],
            'availableYears' => $this->availableResultYears(),
            'preparedCount' => $preparedCount,
            'filterError' => null,
        ]);
    }

    public function downloadGeneratedReport(Request $request)
    {
        $format = $request->query('format');
        $year = $request->query('year');

        if ($format !== 'pdf') {
            return redirect()
                ->route('reports.generate', ['year' => $year])
                ->withErrors(['format' => 'Please select a valid file format']);
        }

        if ($request->has('year') && $year !== null && $year !== '' && (!is_string($year) || !preg_match('/^\d{4}$/', $year))) {
            return redirect()
                ->route('reports.generate')
                ->withErrors(['year' => 'Please select a valid filter option']);
        }

        $evaluations = $this->resultReportQuery(is_string($year) && $year !== '' ? $year : null)->get();
        $pdf = $this->buildGeneratedReportPdf($evaluations, is_string($year) && $year !== '' ? $year : null);
        $filename = 'results-summary-report' . ($year ? '-' . Str::slug((string) $year) : '') . '.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    protected function resultReportQuery(?string $year)
    {
        $query = SubmissionEvaluation::query()
            ->with(['submission', 'evaluator'])
            ->where('status', 'submitted')
            ->latest('submitted_at');

        if ($year) {
            $query->whereYear('submitted_at', $year);
        }

        return $query;
    }

    protected function availableResultYears(): Collection
    {
        return SubmissionEvaluation::query()
            ->where('status', 'submitted')
            ->whereNotNull('submitted_at')
            ->pluck('submitted_at')
            ->map(fn ($submittedAt) => $submittedAt?->format('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();
    }

    protected function buildGeneratedReportPdf(Collection $evaluations, ?string $year): string
    {
        $totalScore = (float) $evaluations->sum(fn ($evaluation) => (float) $evaluation->total_score);
        $maxScore = (float) $evaluations->sum(fn ($evaluation) => (float) $evaluation->max_score);
        $average = $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 2) : 0;

        $lines = [
            'Results Summary Report',
            'Year: ' . ($year ?: 'All years'),
            'Reviewed Submissions: ' . $evaluations->count(),
            'Total Score: ' . number_format($totalScore, 2) . ' / ' . number_format($maxScore, 2),
            'Average: ' . number_format($average, 2) . '%',
            '',
            'Faculty Results',
        ];

        foreach ($evaluations as $evaluation) {
            $lines[] = ($evaluation->submission?->ptj_name ?? 'N/A')
                . ' | '
                . ($evaluation->submitted_at?->format('Y-m-d') ?? '-')
                . ' | '
                . number_format((float) $evaluation->total_score, 2)
                . ' / '
                . number_format((float) $evaluation->max_score, 2);
        }

        if ($evaluations->isEmpty()) {
            $lines[] = 'No results found';
        }

        $textCommands = ['BT', '/F1 12 Tf', '50 780 Td', '14 TL'];
        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $textCommands[] = 'T*';
            }
            $textCommands[] = '(' . $this->escapePdfText($line) . ') Tj';
        }
        $textCommands[] = 'ET';

        return $this->buildSimplePdf(implode("\n", $textCommands));
    }

    protected function buildSimplePdf(string $contentStream): string
    {
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "5 0 obj\n<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . "\nendstream\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF\n";

        return $pdf;
    }

    protected function escapePdfText(string $text): string
    {
        $text = str_replace(["\\", "(", ")", "\r", "\n"], ["\\\\", "\\(", "\\)", " ", " "], $text);

        return mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
    }
}
