<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExamSessionController extends Controller
{
    /**
     * Show pre-flight check page before exam.
     */
    public function preflight(Exam $exam): Response
    {
        // Check if user already has an ongoing session
        $existingSession = ExamSession::where('user_id', auth()->id())
            ->where('exam_id', $exam->id)
            ->where('status', 'ongoing')
            ->first();

        if ($existingSession) {
            return redirect()->route('exam.take', $existingSession);
        }

        return Inertia::render('User/PreFlight', [
            'exam' => $exam,
        ]);
    }

    /**
     * Start an exam session.
     */
    public function start(Exam $exam)
    {
        // Check if user already completed this exam
        $completed = ExamSession::where('user_id', auth()->id())
            ->where('exam_id', $exam->id)
            ->where('status', 'completed')
            ->exists();

        if ($completed) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda sudah menyelesaikan ujian ini.');
        }

        // Check for ongoing session
        $existingSession = ExamSession::where('user_id', auth()->id())
            ->where('exam_id', $exam->id)
            ->where('status', 'ongoing')
            ->first();

        if ($existingSession) {
            return redirect()->route('exam.take', $existingSession);
        }

        // Create new session
        $session = ExamSession::create([
            'user_id' => auth()->id(),
            'exam_id' => $exam->id,
            'start_time' => Carbon::now(),
            'end_time' => Carbon::now()->addMinutes($exam->duration_minutes),
            'status' => 'ongoing',
        ]);

        return redirect()->route('exam.take', $session);
    }

    /**
     * Display the exam interface.
     */
    public function take(ExamSession $session): Response
    {
        // Verify ownership
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if session is still valid
        if (!$session->isOngoing()) {
            return redirect()->route('exam.result', $session);
        }

        // Check if time expired
        if (Carbon::now()->gt($session->end_time)) {
            $this->finishExam($session);
            return redirect()->route('exam.result', $session);
        }

        $session->load(['exam.questions', 'answers']);

        // Calculate remaining time
        $remainingSeconds = Carbon::now()->diffInSeconds($session->end_time, false);

        return Inertia::render('User/ExamInterface', [
            'session' => $session,
            'remainingSeconds' => max(0, $remainingSeconds),
        ]);
    }

    /**
     * Save an answer.
     */
    public function saveAnswer(Request $request, ExamSession $session)
    {
        // Verify ownership
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$session->isOngoing()) {
            return response()->json(['error' => 'Sesi sudah berakhir'], 400);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'exists:questions,id'],
            'answer' => ['nullable', 'string'],
        ]);

        ExamAnswer::updateOrCreate(
            [
                'exam_session_id' => $session->id,
                'question_id' => $validated['question_id'],
            ],
            [
                'answer' => $validated['answer'],
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Submit and finish the exam.
     */
    public function submit(ExamSession $session)
    {
        // Verify ownership
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$session->isOngoing()) {
            return redirect()->route('exam.result', $session);
        }

        $this->finishExam($session);

        return redirect()->route('exam.result', $session);
    }

    /**
     * Disqualify the session (called by proctoring).
     */
    public function disqualify(Request $request, ExamSession $session)
    {
        // Verify ownership
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$session->isOngoing()) {
            return response()->json(['error' => 'Sesi sudah berakhir'], 400);
        }

        $session->update([
            'status' => 'disqualified',
            'end_time' => Carbon::now(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Display the exam result.
     */
    public function result(ExamSession $session): Response
    {
        // Verify ownership
        if ($session->user_id !== auth()->id()) {
            abort(403);
        }

        $session->load(['exam.questions', 'answers.question']);

        return Inertia::render('User/Result', [
            'session' => $session,
        ]);
    }

    /**
     * Finish exam and calculate score.
     */
    private function finishExam(ExamSession $session): void
    {
        $session->load(['exam.questions', 'answers']);

        $totalQuestions = $session->exam->questions->count();
        $correctAnswers = 0;

        foreach ($session->answers as $answer) {
            if ($answer->isCorrect()) {
                $correctAnswers++;
            }
        }

        $score = $totalQuestions > 0
            ? round(($correctAnswers / $totalQuestions) * 100, 2)
            : 0;

        $session->update([
            'status' => 'completed',
            'end_time' => Carbon::now(),
            'score' => $score,
        ]);
    }
}
