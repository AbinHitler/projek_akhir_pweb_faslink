<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('loan_facilities');
    }

    public function down(): void
    {
        // Tabel lama tidak dibuat ulang; pengajuan memakai kolom
        // loans.facility_name + loans.quantity.
    }
};
