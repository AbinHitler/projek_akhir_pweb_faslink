<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('handovers')) {
            Schema::create('handovers', function (Blueprint $table) {
                $table->id();

                $table->foreignId('loan_id')
                    ->unique()
                    ->constrained('loans')
                    ->cascadeOnDelete();

                $table->foreignId('admin_id')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('received_by', 150);
                $table->dateTime('handed_at');
                $table->string('item_condition', 20)->default('baik');
                $table->text('notes')->nullable();

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('returns')) {
            Schema::create('returns', function (Blueprint $table) {
                $table->id();

                $table->foreignId('loan_id')
                    ->unique()
                    ->constrained('loans')
                    ->cascadeOnDelete();

                $table->foreignId('admin_id')
                    ->constrained('users')
                    ->restrictOnDelete();

                $table->string('returned_by', 150);
                $table->dateTime('returned_at');
                $table->string('item_condition', 20)->default('baik');
                $table->text('damage_note')->nullable();
                $table->text('notes')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
        Schema::dropIfExists('handovers');
    }
};
