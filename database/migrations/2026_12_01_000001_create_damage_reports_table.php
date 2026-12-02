<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('damage_reports')) {
            Schema::create('damage_reports', function (Blueprint $table) {
                $table->id();

                $table->foreignId('loan_id')
                    ->nullable()
                    ->constrained('loans')
                    ->nullOnDelete();

                $table->string('facility_name', 150);
                $table->unsignedInteger('quantity')->default(1);
                $table->string('damage_type', 20);
                $table->text('description')->nullable();
                $table->string('status', 20)->default('open');

                $table->foreignId('reported_by')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->foreignId('resolved_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->timestamp('resolved_at')->nullable();
                $table->text('resolution_note')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('damage_reports');
    }
};
