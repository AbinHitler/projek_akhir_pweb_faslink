<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom ini tidak pernah dipakai: setiap pengajuan hanya menyimpan
        // satu dokumen pendukung lewat LoanDocument.
        if (Schema::hasColumn('loan_documents', 'document_type')) {
            Schema::table('loan_documents', function (Blueprint $table) {
                $table->dropColumn('document_type');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('loan_documents', 'document_type')) {
            Schema::table('loan_documents', function (Blueprint $table) {
                $table->string('document_type', 30)->default('pendukung')->after('loan_id');
            });
        }
    }
};
