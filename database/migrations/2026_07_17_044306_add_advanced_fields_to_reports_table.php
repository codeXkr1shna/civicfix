<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete()->after('priority');
            $table->foreignId('merged_into_id')->nullable()->constrained('reports')->nullOnDelete()->after('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
            $table->dropForeign(['merged_into_id']);
            $table->dropColumn(['assigned_to', 'merged_into_id']);
        });
    }
};
