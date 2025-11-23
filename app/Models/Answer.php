<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model {
    protected $fillable = ['attempt_id','question_id','option_ids','text_answer','score'];
    protected $casts = ['option_ids' => 'array'];
    public function attempt(){ return $this->belongsTo(Attempt::class); }
    public function question(){ return $this->belongsTo(Question::class); }
}