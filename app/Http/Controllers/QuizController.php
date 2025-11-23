<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;

class QuizController extends Controller
{
    public function dashboard()
    {
        $quizzes = Quiz::all();
        return view('dashboard', compact('quizzes'));
    }

    public function startQuiz($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $questions = Question::where('quiz_id', $quizId)->get();
        return view('quiz.start', compact('quiz', 'questions'));
    }

    public function submitQuiz(Request $request)
    {
        $answers = $request->input('answers', []);
        $score = 0;
        foreach ($answers as $questionId => $userAnswer) {
            $question = Question::find($questionId);
            if ($question && $question->correct_option === $userAnswer) {
                $score++;
            }
        }

        return view('quiz.result', compact('score'));
    }
}