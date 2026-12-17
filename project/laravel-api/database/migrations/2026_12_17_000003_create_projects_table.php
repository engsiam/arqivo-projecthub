<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->text('description')->nullable();
            $t->string('status')->default('planning'); $t->string('priority')->default('medium');
            $t->decimal('budget', 12, 2)->default(0); $t->date('deadline')->nullable(); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('projects'); }
};
