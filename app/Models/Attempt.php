<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model {
    protected $fillable = ['user_id','quiz_id','score','started_at','finished_at','meta'];
    protected $casts = ['meta' => 'array'];
    public function quiz(){ return $this->belongsTo(Quiz::class); }
    public function answers(){ return $this->hasMany(Answer::class); }
}