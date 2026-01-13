<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ResultController extends Controller
{
    /**
     * Display a listing of exam results.
     */
    public function index(Request $request): Response
    {
        $query = ExamSession::with(['user', 'exam']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sessions = $query->latest()->paginate(10)->withQueryString();
        $exams = Exam::all(['id', 'title']);

        return Inertia::render('Admin/Results/Index', [
            'sessions' => $sessions,
            'exams' => $exams,
            'filters' => $request->only(['search', 'exam_id', 'status']),
        ]);
    }

    /**
     * Display the specified exam session result.
     */
    public function show(ExamSession $session): Response
    {
        $session->load([
            'user',
            'exam.questions',
            'answers.question',
            'proctoringLogs',
        ]);

        return Inertia::render('Admin/Results/Show', [
            'session' => $session,
        ]);
    }
}
