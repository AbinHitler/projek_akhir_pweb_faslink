
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (!Schema::hasColumn('facilities', 'stock_total')) {
                $table->unsignedInteger('stock_total')->default(0);
            }

            if (!Schema::hasColumn('facilities', 'stock_damaged')) {
                $table->unsignedInteger('stock_damaged')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (Schema::hasColumn('facilities', 'stock_damaged')) {
                $table->dropColumn('stock_damaged');
            }

            if (Schema::hasColumn('facilities', 'stock_total')) {
                $table->dropColumn('stock_total');
            }
        });
    }
};
