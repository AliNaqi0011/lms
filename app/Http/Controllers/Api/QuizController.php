<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Traits\SecureInput;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    use SecureInput;
    public function index()
    {
        $user = auth()->user();
        $courseIds = $user->enrollments()->pluck('course_id');
        
        $quizzes = Quiz::whereIn('course_id', $courseIds)
            ->with('course')
            ->get()
            ->map(function($quiz) {
                return [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'description' => $quiz->description,
                    'course' => $quiz->course->title,
                    'questions_count' => $quiz->questions()->count(),
                    'time_limit' => $quiz->time_limit_minutes,
                    'max_attempts' => $quiz->max_attempts,
                    'passing_score' => $quiz->passing_score,
                    'is_active' => $quiz->is_active
                ];
            });

        return response()->json(['data' => $quizzes]);
    }

    public function show($id)
    {
        // Validate ID parameter
        if (!is_numeric($id) || $id <= 0) {
            return response()->json(['error' => 'Invalid quiz ID'], 400);
        }
        
        $quiz = Quiz::with(['course', 'questions'])->where('id', '=', (int)$id)->firstOrFail();
        $user = auth()->user();
        
        // Check if user is enrolled
        $enrollment = $user->enrollments()->where('course_id', '=', $quiz->course_id)->first();
        if (!$enrollment) {
            return response()->json(['message' => 'Not enrolled in this course'], 403);
        }

        $questions = $quiz->questions->map(function($question) {
            return [
                'id' => $question->id,
                'question' => $question->question,
                'type' => $question->type,
                'options' => $question->options,
                'marks' => $question->marks
            ];
        });

        return response()->json([
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'time_limit' => $quiz->time_limit_minutes,
                'total_marks' => $questions->sum('marks')
            ],
            'questions' => $questions
        ]);
    }

    public function submit(Request $request, $id)
    {
        // Validate ID parameter
        if (!is_numeric($id) || $id <= 0) {
            return response()->json(['error' => 'Invalid quiz ID'], 400);
        }
        
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|string|max:1000'
        ]);
        
        // Sanitize answers
        $sanitizedAnswers = [];
        foreach ($validated['answers'] as $questionId => $answer) {
            if (is_numeric($questionId)) {
                $sanitizedAnswers[(int)$questionId] = $this->sanitizeInput($answer);
            }
        }

        $quiz = Quiz::with('questions')->where('id', '=', (int)$id)->firstOrFail();
        $user = auth()->user();

        $totalMarks = 0;
        $obtainedMarks = 0;

        foreach ($quiz->questions as $question) {
            $totalMarks += $question->marks;
            $userAnswer = $sanitizedAnswers[$question->id] ?? '';
            
            if (strtolower(trim($userAnswer)) === strtolower(trim($question->correct_answer))) {
                $obtainedMarks += $question->marks;
            }
        }

        $percentage = ($obtainedMarks / $totalMarks) * 100;
        $passed = $percentage >= $quiz->passing_score;

        // Store quiz result (you can create a QuizResult model)
        
        return response()->json([
            'score' => round($percentage),
            'marks' => $obtainedMarks,
            'total_marks' => $totalMarks,
            'passed' => $passed,
            'message' => $passed ? 'Congratulations! You passed the quiz.' : 'You need to score at least ' . $quiz->passing_score . '% to pass.'
        ]);
    }
}