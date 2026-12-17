<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('tasks', function (Blueprint $t) {
            $t->id(); $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('title'); $t->text('description')->nullable();
            $t->string('status')->default('todo'); $t->string('priority')->default('medium');
            $t->date('due_date')->nullable(); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tasks'); }
};
