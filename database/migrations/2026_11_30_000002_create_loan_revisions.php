<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('loan_revisions')) Schema::create('loan_revisions', function (Blueprint $table) {
            $table->id(); $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('request_note'); $table->string('status',30)->default('pending_admin'); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('loan_revisions'); }
};
