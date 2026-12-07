<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('evaluator_name', 150);
            $table->date('evaluation_date');
            $table->decimal('work_quality', 4, 1);
            $table->decimal('productivity', 4, 1);
            $table->decimal('punctuality', 4, 1);
            $table->decimal('teamwork', 4, 1);
            $table->decimal('global_score', 4, 2);
            $table->text('comments');
            $table->text('recommendations')->nullable();
            $table->timestamps();

            $table->index('evaluation_date');
            $table->index('global_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
