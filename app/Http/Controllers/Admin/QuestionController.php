<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class QuestionController extends Controller
{
    /**
     * Display a listing of questions for an exam.
     */
    public function index(Request $request, Exam $exam): Response
    {
        $questions = $exam->questions()->latest()->paginate(10);

        return Inertia::render('Admin/Questions/Index', [
            'exam' => $exam,
            'questions' => $questions,
        ]);
    }

    /**
     * Show the form for creating a new question.
     */
    public function create(Exam $exam): Response
    {
        return Inertia::render('Admin/Questions/Create', [
            'exam' => $exam,
        ]);
    }

    /**
     * Store a newly created question.
     */
    public function store(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:multiple_choice,essay'],
            'question_text' => ['required', 'string'],
            'question_image' => ['nullable', 'image', 'max:2048'],
            'options' => ['required_if:type,multiple_choice', 'nullable', 'array'],
            'options.A' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options.B' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options.C' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options.D' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'correct_answer' => ['required_if:type,multiple_choice', 'nullable', 'string'],
        ]);

        $validated['exam_id'] = $exam->id;

        if ($request->hasFile('question_image')) {
            $validated['question_image'] = $request->file('question_image')
                ->store('questions', 'public');
        }

        Question::create($validated);

        return redirect()->route('admin.exams.questions.index', $exam)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified question.
     */
    public function edit(Exam $exam, Question $question): Response
    {
        return Inertia::render('Admin/Questions/Edit', [
            'exam' => $exam,
            'question' => $question,
        ]);
    }

    /**
     * Update the specified question.
     */
    public function update(Request $request, Exam $exam, Question $question)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:multiple_choice,essay'],
            'question_text' => ['required', 'string'],
            'question_image' => ['nullable', 'image', 'max:2048'],
            'options' => ['required_if:type,multiple_choice', 'nullable', 'array'],
            'options.A' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options.B' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options.C' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'options.D' => ['required_if:type,multiple_choice', 'nullable', 'string'],
            'correct_answer' => ['required_if:type,multiple_choice', 'nullable', 'string'],
        ]);

        if ($request->hasFile('question_image')) {
            // Delete old image
            if ($question->question_image) {
                Storage::disk('public')->delete($question->question_image);
            }
            $validated['question_image'] = $request->file('question_image')
                ->store('questions', 'public');
        }

        $question->update($validated);

        return redirect()->route('admin.exams.questions.index', $exam)
            ->with('success', 'Soal berhasil diupdate.');
    }

    /**
     * Remove the specified question.
     */
    public function destroy(Exam $exam, Question $question)
    {
        if ($question->question_image) {
            Storage::disk('public')->delete($question->question_image);
        }

        $question->delete();

        return redirect()->route('admin.exams.questions.index', $exam)
            ->with('success', 'Soal berhasil dihapus.');
    }
}
