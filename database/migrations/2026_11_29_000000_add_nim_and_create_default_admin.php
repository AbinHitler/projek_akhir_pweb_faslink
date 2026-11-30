<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'nim')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nim', 30)->nullable()->unique()->after('name');
            });
        }

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@fastlink.test'],
            [
                'name' => 'Admin FASLINK',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('users')->where('email', 'admin@fastlink.test')->delete();

        if (Schema::hasColumn('users', 'nim')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['nim']);
                $table->dropColumn('nim');
            });
        }
    }
};
