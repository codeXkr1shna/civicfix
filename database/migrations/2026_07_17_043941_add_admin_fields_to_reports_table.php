<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('assigned_department')->nullable()->after('status');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium')->after('assigned_department');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['assigned_department', 'priority']);
        });
    }
};
