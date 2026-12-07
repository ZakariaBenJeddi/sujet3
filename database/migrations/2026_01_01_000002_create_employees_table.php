<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->string('matricule', 20)->unique();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('email', 150)->unique();
            $table->string('phone', 30);
            $table->string('address', 255);
            $table->enum('gender', ['homme', 'femme']);
            $table->date('birth_date');
            $table->date('hire_date');
            $table->string('position', 120);
            $table->decimal('salary', 10, 2);
            $table->enum('status', ['actif', 'inactif'])->default('actif');
            $table->decimal('leave_balance', 5, 1)->default(30);
            $table->timestamps();

            $table->index('status');
            $table->index('last_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
