<?php
namespace App\Http\Controllers;

use App\Models\{Attempt, Quiz, Answer};
use Illuminate\Http\Request;

class AttemptController extends Controller {
    public function start(Quiz $quiz){
        $attempt = Attempt::create([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'started_at' => now()
        ]);
        return view('attempts.take', compact('quiz','attempt'));
    }

    public function submit(Request $request, Attempt $attempt){
        $quiz = $attempt->quiz;
        $score = 0;
        foreach ($quiz->questions as $question){
            $input = $request->input('question_'.$question->id);
            $answer = Answer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'option_ids' => is_array($input) ? $input : [$input],
            ]);
            $correctOptions = $question->options->where('is_correct', true)->pluck('id')->toArray();
            if ($correctOptions == $answer->option_ids) $score += $question->points;
        }
        $attempt->update(['score'=>$score,'finished_at'=>now()]);
        return redirect()->route('attempts.show',$attempt);
    }

    public function show(Attempt $attempt){
        return view('attempts.result', compact('attempt'));
    }
}