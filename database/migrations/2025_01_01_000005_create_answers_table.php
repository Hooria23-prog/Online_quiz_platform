<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->json('option_ids')->nullable();
            $table->text('text_answer')->nullable();
            $table->integer('score')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('answers'); }
};