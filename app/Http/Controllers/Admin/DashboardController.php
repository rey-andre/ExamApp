<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): Response
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_exams' => Exam::count(),
            'active_exams' => Exam::where('is_active', true)->count(),
            'total_sessions' => ExamSession::count(),
            'completed_sessions' => ExamSession::where('status', 'completed')->count(),
            'disqualified_sessions' => ExamSession::where('status', 'disqualified')->count(),
        ];

        $recentSessions = ExamSession::with(['user', 'exam'])
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentSessions' => $recentSessions,
        ]);
    }
}
