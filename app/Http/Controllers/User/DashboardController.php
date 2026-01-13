<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard with available exams.
     */
    public function index(): Response
    {
        $exams = Exam::active()
            ->withCount('questions')
            ->get()
            ->map(function ($exam) {
                // Check if user already has a session for this exam
                $session = ExamSession::where('user_id', auth()->id())
                    ->where('exam_id', $exam->id)
                    ->first();

                $exam->user_session = $session;
                return $exam;
            });

        $completedSessions = ExamSession::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->with('exam')
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('User/Dashboard', [
            'exams' => $exams,
            'completedSessions' => $completedSessions,
        ]);
    }
}
