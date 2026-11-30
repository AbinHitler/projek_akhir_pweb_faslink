<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('loan_facilities')) {
            Schema::create('loan_facilities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('loan_id')->constrained('loans')->cascadeOnDelete();
                $table->foreignId('facility_id')->constrained('facilities')->restrictOnDelete();
                $table->unsignedInteger('quantity')->default(1);
                $table->timestamps();
                $table->unique(['loan_id', 'facility_id']);
            });
        }
        if (Schema::hasTable('loan_documents') && !Schema::hasColumn('loan_documents', 'document_type')) {
            Schema::table('loan_documents', function (Blueprint $table) {
                $table->string('document_type', 30)->default('pendukung')->after('loan_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_facilities');
        if (Schema::hasTable('loan_documents') && Schema::hasColumn('loan_documents', 'document_type')) {
            Schema::table('loan_documents', fn (Blueprint $table) => $table->dropColumn('document_type'));
        }
    }
};
