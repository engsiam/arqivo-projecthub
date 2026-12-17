<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('clients', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('company'); $t->string('email')->unique();
            $t->string('phone')->nullable(); $t->string('status')->default('active'); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('clients'); }
};
